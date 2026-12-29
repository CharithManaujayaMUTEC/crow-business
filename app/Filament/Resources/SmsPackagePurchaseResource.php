<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SmsPackagePurchaseResource\Pages\ListSmsPackagePurchases;
use App\Models\SmsPackagePurchase;
use App\Models\SmsPackage;
use App\Models\SmsApiClient;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Illuminate\Support\Str;
use Filament\Notifications\Notification;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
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
        return auth()->user()?->can('Create:SmsPackage') ?? false;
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
        ])->headerActions([
            Action::make('activateManualPurchase')
                ->label('Activate package manually')
                ->visible(fn (): bool => static::canCreate())
                ->schema([
                    Select::make('sms_api_client_id')->label('Business')->options(fn () => SmsApiClient::where('enabled', true)->orderBy('name')->pluck('name', 'id'))->searchable()->required(),
                    Select::make('package_id')->label('SMS package')->options(fn () => SmsPackage::where('enabled', true)->orderBy('sort_order')->pluck('name', 'id'))->searchable()->required(),
                    TextInput::make('payment_id')->label('Payment reference')->required()->maxLength(255)
                        ->helperText('Enter a unique reference for this manual activation.'),
                ])
                ->requiresConfirmation()
                ->modalDescription('This immediately activates the selected package for the business through its SMS purchase feed.')
                ->action(function (array $data): void {
                    $package = SmsPackage::where('enabled', true)->findOrFail($data['package_id']);
                    $client = SmsApiClient::where('enabled', true)->findOrFail($data['sms_api_client_id']);
                    abort_if(SmsPackagePurchase::withTrashed()->where('payment_id', $data['payment_id'])->exists(), 409, 'Payment reference already used.');
                    SmsPackagePurchase::create([
                        'order_id' => 'MANUAL-SMS-'.Str::upper(Str::random(20)),
                        'sms_api_client_id' => $client->id,
                        'package_id' => $package->id,
                        'package_name' => $package->name,
                        'sms_count' => $package->sms_count,
                        'validity_days' => $package->validity_days,
                        'amount' => $package->price,
                        'currency' => 'LKR',
                        'payment_method' => 'manual',
                        'payment_status' => 'paid',
                        'payment_id' => $data['payment_id'],
                        'purchased_at' => now(),
                        'confirmed_at' => now(),
                        'confirmed_by' => auth()->id(),
                        'buyer' => ['first_name' => $client->name, 'email' => auth()->user()->email],
                    ]);
                    Notification::make()->title('SMS package activated')->success()->send();
                }),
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
            Action::make('cancelPayment')
                ->label('Cancel request')
                ->color('danger')
                ->visible(fn (SmsPackagePurchase $record): bool => $record->payment_status === 'pending'
                    && $record->payment_method === 'payhere-link'
                    && (auth()->user()?->can('Update:SmsPackage') ?? false))
                ->requiresConfirmation()
                ->modalDescription('Cancel this request only after checking that no payment was received. The buyer will not receive SMS credits.')
                ->action(function (SmsPackagePurchase $record): void {
                    DB::transaction(function () use ($record): void {
                        $purchase = SmsPackagePurchase::lockForUpdate()->findOrFail($record->id);
                        abort_unless($purchase->payment_status === 'pending' && $purchase->payment_method === 'payhere-link', 409);
                        $purchase->update(['payment_status' => 'cancelled']);
                    });
                    Notification::make()->title('Purchase request cancelled')->success()->send();
                }),
        ])->toolbarActions([
            BulkAction::make('deleteCancelled')
                ->label('Delete cancelled')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription('Only cancelled purchase requests will be deleted. Paid purchases are retained.')
                ->visible(fn (): bool => auth()->user()?->can('DeleteAny:SmsPackage') ?? false)
                ->action(function (Collection $records): void {
                    $deleted = SmsPackagePurchase::whereKey($records->pluck('id'))
                        ->where('payment_status', 'cancelled')->delete();
                    Notification::make()->title("Deleted {$deleted} cancelled requests")->success()->send();
                })
                ->deselectRecordsAfterCompletion(),
        ])->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListSmsPackagePurchases::route('/')];
    }
}
