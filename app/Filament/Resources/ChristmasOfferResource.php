<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChristmasOfferResource\Pages;
use App\Models\ChristmasOffer;
use App\Services\ChristmasOfferService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ChristmasOfferResource extends Resource
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;

    protected static string|UnitEnum|null $navigationGroup = 'Customers';

    protected static ?string $navigationLabel = 'Christmas Offers';

    protected static ?string $modelLabel = 'Christmas offer';

    protected static ?int $navigationSort = 60;

    protected static ?string $model = ChristmasOffer::class;

    public static function form(Schema $schema): Schema
    {
        $packages = collect(config('christmas.packages'));

        return $schema->components([
            Section::make('Offer')
                ->description('The customer opens a private page showing their website with Christmas decorations, this price and your yes/no buttons.')
                ->schema([
                    Select::make('customer_id')
                        ->relationship('customer', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    TextInput::make('website_url')
                        ->label('Customer website')
                        ->url()
                        ->placeholder('https://example.lk')
                        ->required(),

                    Select::make('package')
                        ->label('Package (optional)')
                        ->helperText('Leave empty to let the customer choose their own package.')
                        ->placeholder('Customer chooses')
                        ->options($packages->mapWithKeys(fn ($p, $key) => [
                            $key => $p['name'].' — LKR '.number_format($p['price']).' · '.$p['tagline'],
                        ])->all())
                        ->live()
                        ->afterStateUpdated(fn ($state, Set $set) => $set('price', $packages[$state]['price'] ?? null)),

                    TextInput::make('price')
                        ->label('Price (optional - only if you negotiated one)')
                        ->numeric()
                        ->prefix('LKR')
                        ->minValue(1),

                    DatePicker::make('valid_until')
                        ->label('Offer valid until'),

                    Textarea::make('message')
                        ->label('Personal note (shown on the page and in the email)')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.name')->label('Customer')->searchable()->sortable(),
                TextColumn::make('package')->badge()->placeholder('Customer chooses')->formatStateUsing(fn ($state) => config("christmas.packages.$state.name", $state)),
                TextColumn::make('price')->money('LKR')->placeholder('-')->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    'accepted' => 'success',
                    'declined' => 'danger',
                    'viewed' => 'warning',
                    'sent' => 'info',
                    default => 'gray',
                }),
                IconColumn::make('email_sent_at')->label('Email')->boolean()->state(fn (ChristmasOffer $r) => (bool) $r->email_sent_at),
                IconColumn::make('sms_sent_at')->label('SMS')->boolean()->state(fn (ChristmasOffer $r) => (bool) $r->sms_sent_at),
                TextColumn::make('ordered_package')->label('Ordered')->badge()->color('success')
                    ->formatStateUsing(fn ($state) => config("christmas.packages.$state.name", $state))->placeholder('-'),
                TextColumn::make('payment_method')->label('Payment')->badge()->placeholder('-'),
                IconColumn::make('paid_at')->label('Paid')->boolean()->state(fn (ChristmasOffer $r) => (bool) $r->paid_at),
                TextColumn::make('invoice.number')->label('Invoice')->placeholder('-'),
                TextColumn::make('view_count')->label('Views')->sortable(),
                TextColumn::make('last_viewed_at')->label('Last viewed')->since()->placeholder('Not opened yet'),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                Action::make('send')
                    ->label(fn (ChristmasOffer $r) => $r->email_sent_at || $r->sms_sent_at ? 'Resend' : 'Send')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->modalHeading('Send Christmas preview link')
                    ->modalDescription(fn (ChristmasOffer $r) => "{$r->customer->name} will receive the private link. ".($r->customerChooses() ? 'They will choose their own package.' : "Package: {$r->packageConfig()['name']} at LKR ".number_format($r->displayPrice(), 2).'.'))
                    ->schema([
                        CheckboxList::make('channels')
                            ->options(['email' => 'Email', 'sms' => 'SMS'])
                            ->descriptions(fn (ChristmasOffer $r) => [
                                'email' => $r->customer->email ?: 'No email on file',
                                'sms' => $r->customer->phone ?: 'No phone on file',
                            ])
                            ->default(['email', 'sms'])
                            ->required(),
                    ])
                    ->action(function (ChristmasOffer $record, array $data): void {
                        if ($problem = $record->sendableGuard()) {
                            Notification::make()->title($problem)->danger()->send();

                            return;
                        }

                        $results = app(ChristmasOfferService::class)->send($record, $data['channels']);

                        Notification::make()
                            ->title('Christmas preview')
                            ->body(collect($results)->implode("\n"))
                            ->success()
                            ->send();
                    }),

                Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->url(fn (ChristmasOffer $r) => $r->publicUrl())
                    ->openUrlInNewTab(),

                Action::make('copy')
                    ->label('Copy link')
                    ->icon('heroicon-o-link')
                    ->color('gray')
                    ->alpineClickHandler(fn (ChristmasOffer $r) => 'window.navigator.clipboard.writeText('.json_encode($r->publicUrl()).'); $tooltip("Link copied", { theme: $store.theme })'),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChristmasOffers::route('/'),
            'create' => Pages\CreateChristmasOffer::route('/create'),
            'edit' => Pages\EditChristmasOffer::route('/{record}/edit'),
        ];
    }
}
