<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SmsPackagePurchaseResource\Pages\ListSmsPackagePurchases;
use App\Models\SmsPackagePurchase;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class SmsPackagePurchaseResource extends Resource
{
    protected static ?string $model = SmsPackagePurchase::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'SMS Purchases';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('ViewAny:SmsPackage') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('order_id')->label('Order')->searchable()->copyable(),
            TextColumn::make('client.name')->label('Business')->placeholder('Not provided'),
            TextColumn::make('buyer_name')->label('Buyer')
                ->getStateUsing(fn (SmsPackagePurchase $record): string => trim(
                    ($record->buyer['first_name'] ?? '').' '.($record->buyer['last_name'] ?? '')
                )),
            TextColumn::make('buyer.phone')->label('Phone')->copyable(),
            TextColumn::make('package_name')->label('Package')->searchable(),
            TextColumn::make('sms_count')->label('SMS')->numeric(),
            TextColumn::make('amount')->money(fn ($record) => $record->currency),
            TextColumn::make('payment_status')->label('Status')->badge(),
            TextColumn::make('payment_id')->label('Payment ID')->copyable(),
            TextColumn::make('purchased_at')->label('Purchased')->dateTime()->sortable(),
        ])->recordActions([
            Action::make('confirmPayment')
                ->label('Confirm payment')
                ->visible(fn (SmsPackagePurchase $record): bool => $record->payment_status === 'pending'
                    && $record->payment_method === 'payhere-link'
                    && (auth()->user()?->can('Update:SmsPackage') ?? false))
                ->schema([TextInput::make('payment_id')->label('PayHere payment ID')->required()->maxLength(255)])
                ->requiresConfirmation()
                ->modalDescription('Confirm only after checking that this package payment succeeded in PayHere.')
                ->action(function (SmsPackagePurchase $record, array $data): void {
                    DB::transaction(function () use ($record, $data): void {
                        $purchase = SmsPackagePurchase::lockForUpdate()->findOrFail($record->id);
                        abort_unless($purchase->payment_status === 'pending' && $purchase->payment_method === 'payhere-link', 409);
                        abort_if(SmsPackagePurchase::where('payment_id', $data['payment_id'])->exists(), 409, 'Payment ID already used.');
                        $purchase->update([
                            'payment_status' => 'paid',
                            'payment_id' => $data['payment_id'],
                            'purchased_at' => now(),
                            'confirmed_at' => now(),
                            'confirmed_by' => auth()->id(),
                        ]);
                    });
                    Notification::make()->title('Payment confirmed')->success()->send();
                }),
        ])->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListSmsPackagePurchases::route('/')];
    }
}
