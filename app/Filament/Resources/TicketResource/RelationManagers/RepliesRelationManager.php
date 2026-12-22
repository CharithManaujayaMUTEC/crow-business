<?php

namespace App\Filament\Resources\TicketResource\RelationManagers;

use App\Models\TicketReply;
use App\Services\TicketNotifier;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RepliesRelationManager extends RelationManager
{
    protected static string $relationship = 'replies';

    protected static ?string $title = 'Conversation';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('body')->label('Message')->required()->rows(5)->columnSpanFull(),
            Toggle::make('is_internal')
                ->label('Internal note (the client will not see it)')
                ->default(false),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime()->sortable(),
                TextColumn::make('author_name')->label('From')
                    ->description(fn (TicketReply $r) => $r->user_id ? 'Crow.lk' : 'Client'),
                TextColumn::make('body')->label('Message')->wrap()->html()
                    ->formatStateUsing(fn ($state) => nl2br(e($state))),
                IconColumn::make('is_internal')->label('Internal')->boolean(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Reply')
                    ->icon('heroicon-o-paper-airplane')
                    ->visible(fn () => auth()->user()?->can('Update:Ticket'))
                    ->mutateDataUsing(function (array $data): array {
                        $data['user_id'] = auth()->id();
                        $data['author_name'] = auth()->user()?->name ?? 'Crow.lk Support';

                        return $data;
                    })
                    ->after(function (TicketReply $record): void {
                        $ticket = $record->ticket;

                        if ($record->is_internal) {
                            return;
                        }

                        $ticket->forceFill([
                            'first_responded_at' => $ticket->first_responded_at ?? now(),
                            'status' => $ticket->status === 'open' ? 'in_progress' : $ticket->status,
                        ])->save();

                        app(TicketNotifier::class)->staffReplied($record);
                    }),
            ])
            ->defaultSort('created_at', 'asc')
            ->paginated(false);
    }
}
