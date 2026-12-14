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

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $before = (float) $this->record->total;
        $data = InvoiceResource::applyItemTotals($data);

        if ((float) ($data['total'] ?? 0) !== $before) {
            $paid = (float) $this->record->payments()->sum('amount');
            $data['balance'] = max(0, round((float) $data['total'] - $paid, 2));
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            CheckoutInvoiceAction::make(),
        ];
    }
}
