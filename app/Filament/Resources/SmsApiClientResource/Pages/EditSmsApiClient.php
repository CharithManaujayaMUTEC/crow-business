<?php

namespace App\Filament\Resources\SmsApiClientResource\Pages;

use App\Filament\Resources\SmsApiClientResource;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditSmsApiClient extends EditRecord
{
    protected static string $resource = SmsApiClientResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['api_token'] = $this->record->api_token;
        $data['purchase_token'] = $this->record->purchase_token;

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('rotateToken')
                ->label('Rotate token')
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('The old token will stop working immediately. The new token remains visible on this SMS Client record.')
                ->form([
                    TextInput::make('api_token')
                        ->label('New API token')
                        ->default(fn (): string => Str::random(64))
                        ->readOnly()
                        ->copyable()
                        ->required()
                        ->helperText('Copy this token into the client application as CROWDESK_API_TOKEN.'),
                ])
                ->action(function (array $data): void {
                    $token = $data['api_token'];
                    $this->record->update(['api_token' => $token]);

                    Notification::make()
                        ->title('New SMS API token')
                        ->body("Set this as CROWDESK_API_TOKEN in the client application: {$token}")
                        ->success()
                        ->persistent()
                        ->send();
                }),
            Action::make('rotatePurchaseToken')
                ->label('Rotate purchase token')
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('The old purchase token will stop working immediately. The new token remains visible on this SMS Client record.')
                ->form([
                    TextInput::make('purchase_token')
                        ->label('New purchase token')
                        ->default(fn (): string => Str::random(64))
                        ->readOnly()
                        ->copyable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $token = $data['purchase_token'];
                    $this->record->update(['purchase_token' => $token]);

                    Notification::make()
                        ->title('New purchase token')
                        ->body("Set this as CROWDESK_PURCHASE_TOKEN in the client application: {$token}")
                        ->success()
                        ->persistent()
                        ->send();
                }),
        ];
    }
}
