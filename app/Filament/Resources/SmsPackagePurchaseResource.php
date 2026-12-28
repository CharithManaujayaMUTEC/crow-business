<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SmsPackagePurchaseResource\Pages\ListSmsPackagePurchases;
use App\Models\SmsPackagePurchase;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SmsPackagePurchaseResource extends Resource
{
    protected static ?string $model = SmsPackagePurchase::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'SMS Purchases';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('ViewAny:SmsPackage') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('order_id')->label('Order')->searchable()->copyable(),
            TextColumn::make('client.name')->label('Business')->placeholder('Not provided'),
            TextColumn::make('buyer_name')->label('Buyer')
                ->getStateUsing(fn (SmsPackagePurchase $record): string => trim(
                    ($record->buyer['first_name'] ?? '').' '.($record->buyer['last_name'] ?? '')
                )),
            TextColumn::make('buyer.phone')->label('Phone')->copyable(),
            TextColumn::make('package_name')->label('Package')->searchable(),
            TextColumn::make('sms_count')->label('SMS')->numeric(),
            TextColumn::make('amount')->money(fn ($record) => $record->currency),
            TextColumn::make('purchased_at')->label('Purchased')->dateTime()->sortable(),
        ])->defaultSort('purchased_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListSmsPackagePurchases::route('/')];
    }
}
