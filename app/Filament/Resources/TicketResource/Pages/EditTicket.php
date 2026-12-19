<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTicket extends EditRecord
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clientView')
                ->label('Client view')
                ->icon('heroicon-o-eye')
                ->color('gray')
                ->url(fn () => $this->record->publicUrl(), true),
            DeleteAction::make(),
        ];
    }
}
