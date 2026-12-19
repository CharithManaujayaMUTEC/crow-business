<?php

namespace App\Filament\Actions;

use App\Models\Invoice;
use App\Services\InvoicePaymentService;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class CheckoutInvoiceAction
{
    public static function make(): Action
    {
        $service = fn (): InvoicePaymentService => app(InvoicePaymentService::class);

        return Action::make('checkout')
            ->label('Checkout & Pay')
            ->icon('heroicon-o-credit-card')
            ->color('success')
            ->modalHeading(fn (Invoice $record) => 'Checkout ' . $record->number)
            ->modalDescription('Records a payment for this invoice and updates its balance and status.')
            ->modalSubmitActionLabel('Record payment')
            ->visible(fn (Invoice $record) => $record->status !== 'cancelled'
                && $service()->outstanding($record) > 0)
            ->fillForm(fn (Invoice $record) => [
                'amount' => $service()->outstanding($record),
                'paid_at' => now()->toDateString(),
                'method' => 'bank',
                'skip_sms' => false,
            ])
            ->schema(fn (Invoice $record) => [
                TextInput::make('amount')
                    ->numeric()
                    ->prefix('LKR')
                    ->required()
                    ->minValue(0.01)
                    ->maxValue($service()->outstanding($record))
                    ->helperText('Outstanding: LKR ' . number_format($service()->outstanding($record), 2)),

                DatePicker::make('paid_at')
                    ->label('Paid on')
                    ->required(),

                Select::make('method')
                    ->options([
                        'cash' => 'Cash',
                        'bank' => 'Bank Transfer',
                        'card' => 'Card',
                        'online' => 'Online',
                    ])
                    ->required(),

                TextInput::make('reference'),

                Textarea::make('notes'),

                Checkbox::make('skip_sms')
                    ->label("Don't send SMS to the customer")
                    ->helperText(fn () => $record->customer?->phone
                        ? 'A payment-received SMS goes to ' . $record->customer->phone . ' unless you tick this.'
                        : 'This customer has no phone number, so no SMS will be sent.'),
            ])
            ->action(function (Invoice $record, array $data, $livewire = null) use ($service): void {
                $payment = $service()->pay($record, $data);

                Notification::make()
                    ->title('Payment recorded')
                    ->body('LKR ' . number_format((float) $payment->amount, 2) . ' received for ' . $record->number . '.')
                    ->success()
                    ->send();

                if ($livewire && method_exists($livewire, 'refreshFormData')) {
                    $livewire->refreshFormData(['status', 'balance']);
                }
            });
    }
}
