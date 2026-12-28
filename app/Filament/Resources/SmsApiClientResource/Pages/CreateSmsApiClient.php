<?php

namespace App\Filament\Resources\SmsApiClientResource\Pages;

use App\Filament\Resources\SmsApiClientResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateSmsApiClient extends CreateRecord
{
    protected static string $resource = SmsApiClientResource::class;

    protected ?string $generatedToken = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->generatedToken = $data['api_token'];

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
            ->body("Copy this token now and set it as CROWDESK_API_TOKEN in the client application. It will not be shown again: {$this->generatedToken}")
            ->success()
            ->persistent()
            ->send();

        $this->generatedToken = null;
    }
}