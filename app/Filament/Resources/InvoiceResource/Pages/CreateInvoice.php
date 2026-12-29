<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use App\Services\DocumentNumberService;
use App\Services\InvoicePaymentService;
use App\Services\Sms\NotifySmsService;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected bool $checkoutAfterCreate = false;

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction(),

            Action::make('createAndCheckout')
                ->label('Create & Checkout')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->action(function (): void {
                    $this->checkoutAfterCreate = true;

                    $this->create();
                }),

            $this->getCancelFormAction(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        if ($this->checkoutAfterCreate) {
            return $this->getResource()::getUrl('edit', [
                'record' => $this->record,
                'checkout' => 1,
            ]);
        }

        return parent::getRedirectUrl();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['number'] = app(DocumentNumberService::class)->invoice();

        $data['balance'] = $data['balance']
            ?? ($data['total'] ?? 0);

        return $data;
    }

    protected function afterCreate(): void
    {
        // Items are saved after the invoice row, and the model recalculates totals then:
        // reload so the SMS sees the real total instead of the initial 0.
        $invoice = $this->record->refresh();
        $invoice->recalculateTotals();
        $invoice = $invoice->refresh()->load('customer');

        $skipSms = (bool) ($this->data['skip_sms'] ?? false);

        // Created as paid / partially paid: record the money in Payments so balance and history are real.
        $status = $this->data['status'] ?? 'issued';

        if (in_array($status, ['paid', 'partially_paid'], true) && (float) $invoice->total > 0) {
            $amount = $status === 'paid'
                ? (float) $invoice->total
                : min((float) ($this->data['amount_paid'] ?? 0), (float) $invoice->total);

            if ($amount > 0) {
                app(InvoicePaymentService::class)->pay($invoice, [
                    'amount' => $amount,
                    'paid_at' => $invoice->issued_at ?? now(),
                    'method' => $this->data['payment_method'] ?? 'bank',
                    'notes' => 'Recorded when the invoice was created.',
                    'skip_sms' => $skipSms,
                ]);

                // The payment SMS replaces the "invoice issued" SMS.
                return;
            }
        }

        if ($skipSms || ! $invoice->customer?->phone) {
            return;
        }

        $amount = number_format(
            (float) $invoice->total,
            2
        );

        $message = "Crow.lk: Invoice {$invoice->number} for LKR {$amount} has been issued.";

        if ($invoice->due_at) {
            $message .= ' Payment is due on '
                . $invoice->due_at->format('d/m/Y')
                . '.';
        }

        app(NotifySmsService::class)->send(
            customer: $invoice->customer,
            message: $message,
            type: 'invoice_issued',
            referenceType: 'invoice',
            referenceId: $invoice->id,
        );
    }
}