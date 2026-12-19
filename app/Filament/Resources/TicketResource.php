<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers\RepliesRelationManager;
use App\Models\Ticket;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use UnitEnum;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLifebuoy;

    protected static string|UnitEnum|null $navigationGroup = 'Customers';

    protected static ?string $navigationLabel = 'Support Tickets';

    protected static ?int $navigationSort = 30;

    public static function getNavigationBadge(): ?string
    {
        $open = Ticket::query()->where('status', 'open')->count();

        return $open ? (string) $open : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Handling')
                ->schema([
                    Select::make('status')->options(Ticket::STATUSES)->required()->native(false),
                    Select::make('priority')->options(Ticket::PRIORITIES)->required()->native(false),
                    Select::make('assigned_to')->label('Assigned to')->relationship('assignee', 'name')->searchable()->preload(),
                ])
                ->columns(3),

            Section::make('Request')
                ->schema([
                    TextEntry::make('number')->label('Ticket'),
                    TextEntry::make('project.name')->label('Site / project')->placeholder('-'),
                    TextEntry::make('customer.name')->label('Customer')->placeholder('-'),
                    TextEntry::make('category')->formatStateUsing(fn ($state) => Ticket::CATEGORIES[$state ?? ''] ?? $state),
                    TextEntry::make('requester_name')->label('Reported by'),
                    TextEntry::make('requester_email')->label('Email')->copyable()->placeholder('-'),
                    TextEntry::make('requester_phone')->label('Phone')->copyable()->placeholder('-'),
                    TextEntry::make('created_at')->label('Opened')->dateTime(),
                    TextEntry::make('subject')->columnSpanFull(),
                    TextEntry::make('description')->columnSpanFull()->prose(),
                    TextEntry::make('page_url')->label('Reported from page')->columnSpanFull()->placeholder('-')
                        ->url(fn ($state) => filter_var($state, FILTER_VALIDATE_URL) ? $state : null, true),
                    TextEntry::make('attachment_path')->label('Screenshot')->columnSpanFull()->placeholder('None')
                        ->formatStateUsing(fn ($state) => $state ? 'Open screenshot' : null)
                        ->url(fn (Ticket $record) => $record->attachment_path ? Storage::disk('public')->url($record->attachment_path) : null, true),
                ])
                ->columns(4),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->label('Ticket')->searchable()->sortable(),
                TextColumn::make('subject')->searchable()->limit(50)->description(fn (Ticket $r) => $r->requester_name),
                TextColumn::make('project.name')->label('Site')->searchable()->sortable()->placeholder('-'),
                TextColumn::make('priority')->badge()->formatStateUsing(fn ($s) => Ticket::PRIORITIES[$s ?? ''] ?? $s)
                    ->color(fn ($s) => match ($s) {
                        'urgent' => 'danger', 'high' => 'warning', 'low' => 'gray', default => 'info',
                    })->sortable(),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($s) => Ticket::STATUSES[$s ?? ''] ?? $s)
                    ->color(fn ($s) => match ($s) {
                        'open' => 'warning', 'in_progress' => 'info', 'waiting_customer' => 'gray',
                        'resolved' => 'success', default => 'gray',
                    })->sortable(),
                TextColumn::make('assignee.name')->label('Assigned')->placeholder('Unassigned'),
                TextColumn::make('created_at')->label('Opened')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(Ticket::STATUSES)->multiple()->default(Ticket::ACTIVE_STATUSES),
                SelectFilter::make('priority')->options(Ticket::PRIORITIES),
                SelectFilter::make('project')->relationship('project', 'name')->searchable()->preload(),
                SelectFilter::make('assigned_to')->label('Assigned to')->relationship('assignee', 'name'),
            ])
            ->recordActions([
                Action::make('resolve')
                    ->label('Resolve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Ticket $r) => ! in_array($r->status, ['resolved', 'closed'], true))
                    ->requiresConfirmation()
                    ->action(fn (Ticket $r) => $r->update(['status' => 'resolved'])),
                EditAction::make()->label('Open'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (Ticket $r) => static::getUrl('edit', ['record' => $r]));
    }

    public static function getRelations(): array
    {
        return [RepliesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
