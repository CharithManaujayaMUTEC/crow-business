<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SmsPackagePurchaseResource\Pages\ListSmsPackagePurchases;
use App\Models\SmsPackagePurchase;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\TextInput;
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
