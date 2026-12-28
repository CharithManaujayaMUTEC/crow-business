<?php

namespace App\Filament\Resources\SmsApiClientResource\Pages;

use App\Filament\Resources\SmsApiClientResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateSmsApiClient extends CreateRecord
{
    protected static string $resource = SmsApiClientResource::class;

    protected ?string $generatedToken = null;
    protected ?string $generatedPurchaseToken = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->generatedToken = $data['api_token'];
        $this->generatedPurchaseToken = $data['purchase_token'];

        return $data;
    }

    protected function getCreatedNotification(): ?Notification
    {
        return null;
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('SMS API token generated')
            ->body("Set these in the client application. CROWDESK_API_TOKEN: {$this->generatedToken} CROWDESK_PURCHASE_TOKEN: {$this->generatedPurchaseToken}. Both remain visible on this SMS Client record.")
            ->success()
            ->persistent()
            ->send();

        $this->generatedToken = null;
        $this->generatedPurchaseToken = null;
    }
}
