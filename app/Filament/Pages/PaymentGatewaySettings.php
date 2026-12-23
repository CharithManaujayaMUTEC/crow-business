<?php

namespace App\Filament\Pages;

use App\Models\PaymentGatewaySetting;
use BackedEnum;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class PaymentGatewaySettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Payment Gateway';

    protected static ?string $title = 'Payment Gateway';

    protected static ?int $navigationSort = 51;

    protected string $view = 'filament.pages.payment-gateway-settings';

    public ?array $data = [];

    /** Holds the merchant secret, so only super admins may manage it. */
    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasRole('super_admin');
    }

    public function mount(): void
    {
        $s = PaymentGatewaySetting::current();

        $this->form->fill([
            'payhere_enabled' => $s->payhere_enabled,
            'payhere_sandbox' => $s->payhere_sandbox,
            'payhere_merchant_id' => $s->payhere_merchant_id,
            'payhere_merchant_secret' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $hasSecret = filled(PaymentGatewaySetting::current()->payhere_merchant_secret);

        return $schema
            ->components([
                Section::make('PayHere (cards, eZ Cash, Genie, bank apps)')
                    ->description('Used by the Christmas offer page so customers can pay while ordering. Bank deposit is always available.')
                    ->schema([
                        Toggle::make('payhere_enabled')->label('Enable card payments')->columnSpanFull(),

                        Toggle::make('payhere_sandbox')
                            ->label('Sandbox (test) mode')
                            ->helperText('Turn off when you go live with real keys.')
                            ->columnSpanFull(),

                        TextInput::make('payhere_merchant_id')->label('Merchant ID'),

                        TextInput::make('payhere_merchant_secret')
                            ->label('Merchant secret')
                            ->password()
                            ->revealable()
                            ->placeholder($hasSecret ? 'Saved - leave blank to keep it' : 'From PayHere > Settings > Domains & Credentials')
                            ->helperText('Stored encrypted.'),

                        Placeholder::make('notify')
                            ->label('PayHere setup')
                            ->content('Add the domain "'.parse_url(config('app.url'), PHP_URL_HOST).'" to your approved domains in PayHere. The payment callback URL used is '.url('/payhere/notify').' (sent automatically).')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        if (blank($data['payhere_merchant_secret'] ?? null)) {
            unset($data['payhere_merchant_secret']); // keep the stored secret
        }

        PaymentGatewaySetting::current()->update($data);

        $this->form->fill(array_merge($data, ['payhere_merchant_secret' => null]));

        Notification::make()->title('Payment gateway settings saved')->success()->send();
    }
}
