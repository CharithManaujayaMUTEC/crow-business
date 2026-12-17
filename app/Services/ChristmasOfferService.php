<?php

namespace App\Services;

use App\Mail\ChristmasOfferMail;
use App\Models\ChristmasOffer;
use App\Services\Sms\NotifySmsService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class ChristmasOfferService
{
    /**
     * Send the demo link by the chosen channels ('email', 'sms').
     *
     * @param  array<int,string>  $channels
     * @return array<string,string>  channel => result message
     */
    public function send(ChristmasOffer $offer, array $channels): array
    {
        if ($problem = $offer->sendableGuard()) {
            throw new \InvalidArgumentException($problem);
        }

        $offer->loadMissing('customer');
        $customer = $offer->customer;
        $results = [];

        if (in_array('email', $channels, true)) {
            if (blank($customer->email)) {
                $results['email'] = 'Skipped: customer has no email address.';
            } else {
                Mail::to($customer->email)->send(new ChristmasOfferMail($offer));
                $offer->email_sent_at = now();
                $results['email'] = 'Email sent to '.$customer->email;
            }
        }

        if (in_array('sms', $channels, true)) {
            if (blank($customer->phone)) {
                $results['sms'] = 'Skipped: customer has no phone number.';
            } else {
                $log = app(NotifySmsService::class)->send(
                    customer: $customer,
                    message: $this->smsText($offer),
                    type: 'christmas_offer',
                    referenceType: ChristmasOffer::class,
                    referenceId: $offer->id,
                );
                $ok = in_array($log->status, ['sent', 'disabled'], true);
                if ($ok) {
                    $offer->sms_sent_at = now();
                }
                $results['sms'] = $log->status === 'sent' ? 'SMS sent to '.$log->phone
                    : ($log->status === 'disabled' ? 'SMS logged but SMS sending is disabled in SMS Settings.' : 'SMS failed, see SMS Logs.');
            }
        }

        if ($offer->email_sent_at || $offer->sms_sent_at) {
            if (! in_array($offer->status, ['viewed', 'accepted', 'declined'], true)) {
                $offer->status = 'sent';
            }
            $offer->save();
        }

        return $results;
    }

    public function smsText(ChristmasOffer $offer): string
    {
        $name = $offer->customer?->company_name ?: $offer->customer?->name ?: 'there';

        return "Hi {$name}, see how your website looks with Christmas decorations: {$offer->publicUrl()} - Crow.lk";
    }

    /** Whether the customer's site may be shown inside our demo page (iframe). Cached for an hour. */
    public function canEmbed(string $url): bool
    {
        return Cache::remember('christmas-embed:'.md5($url), 3600, function () use ($url): bool {
            try {
                $response = Http::timeout(6)->withHeaders(['User-Agent' => 'Mozilla/5.0 CrowChristmasPreview'])->get($url);
            } catch (\Throwable) {
                return false;
            }

            if (! $response->successful()) {
                return false;
            }

            $frameOptions = strtolower((string) $response->header('X-Frame-Options'));
            if ($frameOptions !== '') {
                return false;
            }

            $csp = strtolower((string) $response->header('Content-Security-Policy'));

            return ! str_contains($csp, 'frame-ancestors');
        });
    }
}
