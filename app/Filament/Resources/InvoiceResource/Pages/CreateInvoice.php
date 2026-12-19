<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use App\Services\DocumentNumberService;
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
        $invoice = $this->record->refresh()->load('customer');

        if (($this->data['skip_sms'] ?? false) || ! $invoice->customer?->phone) {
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