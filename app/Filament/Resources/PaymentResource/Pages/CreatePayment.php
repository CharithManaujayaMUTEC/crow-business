<?php

namespace App\Filament\Resources\PaymentResource\Pages;

use App\Filament\Resources\PaymentResource;
use App\Services\InvoicePaymentService;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    protected function afterCreate(): void
    {
        app(InvoicePaymentService::class)->afterRecorded(
            $this->record,
            ! ($this->data['skip_sms'] ?? false)
        );
    }
}
