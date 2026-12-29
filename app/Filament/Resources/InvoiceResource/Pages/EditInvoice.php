<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Actions\CheckoutInvoiceAction;
use App\Filament\Resources\InvoiceResource;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    public function mount(int | string $record): void
    {
        parent::mount($record);

        // Arrive here from "Create & Checkout" with the payment modal open.
        if (request()->boolean('checkout')) {
            $this->mountAction('checkout');
        }
    }

    protected function afterSave(): void
    {
        // Items may have been added, changed or removed: settle totals, balance and status on the server.
        $this->record->refresh()->recalculateTotals();

        $this->refreshFormData(['subtotal', 'total', 'balance', 'status']);
    }

    protected function getHeaderActions(): array
    {
        return [
            CheckoutInvoiceAction::make(),
        ];
    }
}
