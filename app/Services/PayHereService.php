<?php

namespace App\Services;

use App\Models\ChristmasOffer;
use App\Models\PaymentGatewaySetting;

class PayHereService
{
    /** Credentials come from Settings > Payment Gateway in the dashboard. */
    private function setting(): PaymentGatewaySetting
    {
        return $this->setting ??= PaymentGatewaySetting::current();
    }

    private ?PaymentGatewaySetting $setting = null;

    private function merchantId(): string
    {
        return (string) $this->setting()->payhere_merchant_id;
    }

    public function configured(): bool
    {
        $s = $this->setting();

        return $s->payhere_enabled && filled($s->payhere_merchant_id) && filled($s->payhere_merchant_secret);
    }

    private function secretHash(): string
    {
        return strtoupper(md5((string) $this->setting()->payhere_merchant_secret));
    }

    private function format(float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }

    /** URL + form fields the browser posts to PayHere's hosted checkout. */
    public function checkout(ChristmasOffer $offer): array
    {
        $invoice = $offer->invoice;
        $amount = $this->format((float) $offer->ordered_price);
        $merchant = $this->merchantId();
        $customer = $offer->customer;
        $parts = preg_split('/\s+/', trim((string) $customer?->name), 2);

        return [
            'url' => $this->setting()->payhere_sandbox
                ? 'https://sandbox.payhere.lk/pay/checkout'
                : 'https://www.payhere.lk/pay/checkout',
            'fields' => [
                'merchant_id' => $merchant,
                'return_url' => route('christmas.demo', $offer->token).'?paid=1',
                'cancel_url' => route('christmas.demo', $offer->token),
                'notify_url' => route('payhere.notify'),
                'order_id' => $invoice->number,
                'items' => 'Christmas website decoration - '.config("christmas.packages.{$offer->ordered_package}.name"),
                'currency' => 'LKR',
                'amount' => $amount,
                'first_name' => $parts[0] ?: 'Customer',
                'last_name' => $parts[1] ?? '-',
                'email' => $offer->order_email ?: ($customer?->email ?: 'no-email@crow.lk'),
                'phone' => $offer->order_phone ?: ($customer?->phone ?: '0000000000'),
                'address' => $customer?->address ?: 'Sri Lanka',
                'city' => 'Colombo',
                'country' => 'Sri Lanka',
                'hash' => strtoupper(md5($merchant.$invoice->number.$amount.'LKR'.$this->secretHash())),
            ],
        ];
    }

    /** Verify the md5sig on PayHere's server callback. */
    public function validNotification(array $d): bool
    {
        if (! $this->configured() || empty($d['md5sig'])) {
            return false;
        }

        $expected = strtoupper(md5(
            ($d['merchant_id'] ?? '').($d['order_id'] ?? '').($d['payhere_amount'] ?? '')
            .($d['payhere_currency'] ?? '').($d['status_code'] ?? '').$this->secretHash()
        ));

        return hash_equals($expected, strtoupper((string) $d['md5sig']))
            && ($d['merchant_id'] ?? '') === $this->merchantId();
    }
}
