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

    protected function getHeaderActions(): array
    {
        return [
            Action::make('rotateToken')
                ->label('Rotate token')
                ->color('warning')
                ->requiresConfirmation()
                ->modalDescription('Copy the generated token before rotating. The old token will stop working immediately.')
                ->form([
                    TextInput::make('api_token')
                        ->label('New API token')
                        ->default(fn (): string => Str::random(64))
                        ->readOnly()
                        ->copyable()
                        ->required()
                        ->helperText('Copy this token into the client application as CROWDESK_API_TOKEN. It cannot be recovered after the dialog closes.'),
                ])
                ->action(function (array $data): void {
                    $token = $data['api_token'];
                    $this->record->update(['api_token' => $token]);

                    Notification::make()
                        ->title('New SMS API token')
                        ->body("Copy this token now and set it as CROWDESK_API_TOKEN in the client application. It will not be shown again: {$token}")
                        ->success()
                        ->persistent()
                        ->send();
                }),
        ];
    }
}