<?php

namespace App\Filament\Resources;
use Filament\Support\Icons\Heroicon;

use BackedEnum;
use UnitEnum;

use App\Filament\Actions\CheckoutInvoiceAction;
use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\RecurringService;
use App\Models\Service;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Finance';
    protected static ?int $navigationSort = 20;
    protected static ?string $model = Invoice::class;

    /** Recompute subtotal / total / balance from the items on screen (prefix climbs out of a repeater row). */
    public static function syncTotals(Get $get, Set $set, string $prefix = '', bool $creating = false): void
    {
        $subtotal = collect($get($prefix.'items') ?? [])->sum(
            fn ($item) => round((float) ($item['quantity'] ?? 0) * (float) ($item['unit_price'] ?? 0), 2)
        );

        $total = max(0, $subtotal - (float) ($get($prefix.'discount') ?? 0) + (float) ($get($prefix.'tax') ?? 0));

        $set($prefix.'subtotal', round($subtotal, 2));
        $set($prefix.'total', round($total, 2));

        if ($creating) {
            $set($prefix.'balance', round($total, 2));
        }
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Invoice Details')
                ->schema([
                    Select::make('customer_id')
                        ->relationship('customer', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('quotation_id')
                        ->relationship('quotation', 'number')
                        ->searchable()
                        ->preload(),

                    Hidden::make('number'),

                    Select::make('status')
                        ->options([
                            'issued' => 'Issued',
                            'partially_paid' => 'Partially Paid',
                            'paid' => 'Paid',
                            'overdue' => 'Overdue',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('issued')
                        ->live()
                        ->required(),

                    Select::make('payment_method')
                        ->label('Payment method')
                        ->options(['bank' => 'Bank Transfer', 'cash' => 'Cash', 'card' => 'Card', 'online' => 'Online'])
                        ->default('bank')
                        ->dehydrated(false)
                        ->visible(fn (Get $get, string $operation) => $operation === 'create' && in_array($get('status'), ['paid', 'partially_paid'], true)),

                    TextInput::make('amount_paid')
                        ->label('Amount already paid')
                        ->numeric()
                        ->prefix('LKR')
                        ->minValue(0.01)
                        ->helperText('A payment for this amount is added to Payments automatically.')
                        ->dehydrated(false)
                        ->required(fn (Get $get) => $get('status') === 'partially_paid')
                        ->visible(fn (Get $get, string $operation) => $operation === 'create' && $get('status') === 'partially_paid'),

                    DatePicker::make('issued_at')
                        ->default(now())
                        ->required(),

                    DatePicker::make('due_at'),

                    Textarea::make('description')
                        ->label('Description')
                        ->columnSpanFull(),

                    Checkbox::make('skip_sms')
                        ->label("Don't send the \"invoice issued\" SMS to the customer")
                        ->dehydrated(false)
                        ->visibleOn('create')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Items')
                ->schema([
                    Repeater::make('items')
                        ->relationship()
                        ->schema([
                            Select::make('item_type')
                                ->label('Type')
                                ->options([
                                    'product' => 'Product',
                                    'service' => 'Service',
                                    'recurring_service' => 'Recurring Service',
                                    'custom' => 'Custom',
                                ])
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (Get $get, Set $set) {
                                    $set('item_id', null);
                                    $set('description', null);
                                    $set('unit_price', 0);
                                    $set('tax_rate', 0);
                                    $set('total', 0);
                                    static::syncTotals($get, $set, '../../');
                                }),

                            Select::make('item_id')
                                ->label('Item')
                                ->options(function (Get $get): array {
                                    return match ($get('item_type')) {
                                        'product' => Product::query()
                                            ->where('is_active', true)
                                            ->orderBy('name')
                                            ->pluck('name', 'id')
                                            ->all(),

                                        'service' => Service::query()
                                            ->where('is_active', true)
                                            ->orderBy('name')
                                            ->pluck('name', 'id')
                                            ->all(),

                                        'recurring_service' => RecurringService::query()
                                            ->with('service')
                                            ->where('status', 'active')
                                            ->get()
                                            ->mapWithKeys(fn ($record) => [
                                                $record->id => $record->service->name
                                                    . ' - '
                                                    . ucfirst($record->frequency),
                                            ])
                                            ->all(),

                                        default => [],
                                    };
                                })
                                ->searchable()
                                ->preload()
                                ->visible(fn (Get $get) => $get('item_type') !== 'custom')
                                ->live()
                                ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                    $type = $get('item_type');

                                    if (! $state || $type === 'custom') {
                                        return;
                                    }

                                    [$description, $price, $taxRate] = match ($type) {
                                        'product' => (function () use ($state) {
                                            $record = Product::find($state);

                                            return [
                                                $record?->description,
                                                $record?->price ?? 0,
                                                $record?->tax_rate ?? 0,
                                            ];
                                        })(),

                                        'service' => (function () use ($state) {
                                            $record = Service::find($state);

                                            return [
                                                $record?->description,
                                                $record?->price ?? 0,
                                                $record?->tax_rate ?? 0,
                                            ];
                                        })(),

                                        'recurring_service' => (function () use ($state) {
                                            $record = RecurringService::with('service')->find($state);

                                            return [
                                                $record?->service?->description,
                                                $record?->amount ?? 0,
                                                $record?->service?->tax_rate ?? 0,
                                            ];
                                        })(),

                                        default => [null, 0, 0],
                                    };

                                    $set('description', $description);
                                    $set('unit_price', $price);
                                    $set('tax_rate', $taxRate);

                                    $quantity = (float) ($get('quantity') ?? 1);

                                    $set('total', round($quantity * (float) $price, 2));
                                    static::syncTotals($get, $set, '../../');
                                }),

                            Textarea::make('description')
                                ->label('Item Description')
                                ->rows(2)
                                ->columnSpanFull(),

                            TextInput::make('quantity')
                                ->numeric()
                                ->default(1)
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                    $set(
                                        'total',
                                        round(
                                            (float) $state * (float) ($get('unit_price') ?? 0),
                                            2
                                        )
                                    );
                                    static::syncTotals($get, $set, '../../');
                                }),

                            TextInput::make('unit_price')
                                ->label('Rate')
                                ->numeric()
                                ->prefix('LKR')
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (Get $get, Set $set, $state): void {
                                    $set(
                                        'total',
                                        round(
                                            (float) ($get('quantity') ?? 1) * (float) $state,
                                            2
                                        )
                                    );
                                    static::syncTotals($get, $set, '../../');
                                }),

                            TextInput::make('tax_rate')
                                ->label('Tax %')
                                ->numeric()
                                ->default(0),

                            TextInput::make('total')
                                ->label('Amount')
                                ->numeric()
                                ->prefix('LKR')
                                ->readOnly()
                                ->dehydrated(true),
                        ])
                        ->columns(2)
                        ->defaultItems(1)
                        ->addActionLabel('Add Item')
                        ->live()
                        ->afterStateUpdated(fn (Get $get, Set $set, string $operation) => static::syncTotals($get, $set, '', $operation === 'create'))
                        ->reorderable()
                        ->collapsible()
                        ->columnSpanFull(),
                ]),

            Section::make('Totals & Notes')
                ->description('Calculated automatically from the items. Adjust the discount or tax if needed.')
                ->schema([
                    TextInput::make('subtotal')
                        ->numeric()
                        ->prefix('LKR')
                        ->default(0)
                        ->readOnly(),

                    TextInput::make('discount')
                        ->numeric()
                        ->prefix('LKR')
                        ->default(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set, string $operation) => static::syncTotals($get, $set, '', $operation === 'create')),

                    TextInput::make('tax')
                        ->numeric()
                        ->prefix('LKR')
                        ->default(0)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set, string $operation) => static::syncTotals($get, $set, '', $operation === 'create')),

                    TextInput::make('total')
                        ->numeric()
                        ->prefix('LKR')
                        ->default(0)
                        ->readOnly()
                        ->required(),

                    TextInput::make('balance')
                        ->numeric()
                        ->prefix('LKR')
                        ->default(0)
                        ->readOnly(),

                    Textarea::make('notes')
                        ->columnSpanFull(),
                ])
                ->columns(2),
                ])
        ->columns([
            'default' => 1,
            'xl' => 2,
        ]);
    }
    
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->searchable()->sortable(),
                TextColumn::make('customer.name')->searchable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('total')->money('LKR'),
                TextColumn::make('balance')->money('LKR'),
                TextColumn::make('due_at')->date(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                CheckoutInvoiceAction::make(),

                EditAction::make(),

                Action::make('pdf')
                    ->label('Download PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function (Invoice $record) {
                        $record->load([
                            'customer',
                            'quotation',
                            'items',
                            'payments',
                        ]);

                        return response()->streamDownload(
                            fn () => print(
                                \Barryvdh\DomPDF\Facade\Pdf::loadView(
                                    'pdf.invoice',
                                    ['invoice' => $record]
                                )->output()
                            ),
                            $record->number . '.pdf'
                        );
                    }),

                Action::make('view_pdf')
                    ->label('View PDF')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Invoice $record) => route(
                        'pdf.invoice',
                        $record
                    ))
                    ->openUrlInNewTab(),

                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoice::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
