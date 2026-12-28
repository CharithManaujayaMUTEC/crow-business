<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SmsApiClientResource\Pages;
use App\Models\SmsApiClient;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class SmsApiClientResource extends Resource
{
    protected static ?string $model = SmsApiClient::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDevicePhoneMobile;
    protected static string|UnitEnum|null $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'SMS Clients';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->unique(ignoreRecord: true)->maxLength(255),
            TextInput::make('sender_id')->label('Approved sender ID')->required()->maxLength(11)
                ->helperText('Use a sender ID approved for the notify.lk account.'),
            TextInput::make('api_token')
                ->label('SMS API token')
                ->default(fn (string $operation): ?string => $operation === 'create' ? Str::random(64) : null)
                ->dehydrated(fn (string $operation): bool => $operation === 'create')
                ->readOnly()
                ->copyable()
                ->required(fn (string $operation): bool => $operation === 'create')
                ->helperText('Copy this token into the client application as CROWDESK_API_TOKEN. Older clients need a token rotation to show a value here.'),
            TextInput::make('purchase_token')
                ->label('Purchase token')
                ->default(fn (string $operation): ?string => $operation === 'create' ? Str::random(64) : null)
                ->dehydrated(fn (string $operation): bool => $operation === 'create')
                ->readOnly()
                ->copyable()
                ->required(fn (string $operation): bool => $operation === 'create')
                ->helperText('Copy this token into the client application as CROWDESK_PURCHASE_TOKEN.'),
            Toggle::make('enabled')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('sender_id')->label('Sender ID'),
            IconColumn::make('enabled')->boolean(),
        ])->headerActions([CreateAction::make()->url(static::getUrl('create'))])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSmsApiClients::route('/'),
            'create' => Pages\CreateSmsApiClient::route('/create'),
            'edit' => Pages\EditSmsApiClient::route('/{record}/edit'),
        ];
    }
}
