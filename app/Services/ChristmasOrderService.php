<?php

namespace App\Services;

use App\Models\ChristmasOffer;
use App\Models\CompanySetting;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ChristmasOrderService
{
    /**
     * Turn the customer's choice on the demo page into an order: record it on the offer
     * and raise an invoice so it flows into the normal Finance workflow.
     */
    public function place(ChristmasOffer $offer, string $package, array $contact): ChristmasOffer
    {
        $packages = config('christmas.packages');
        abort_unless(isset($packages[$package]), 422, 'Unknown package.');

        if ($offer->ordered_at) {
            return $offer; // double click / reload: never create a second order
        }

        // The price agreed in the offer is kept for the offered package; others use the list price.
        $price = $package === $offer->package && (float) $offer->price > 0
            ? (float) $offer->price
            : (float) $packages[$package]['price'];

        $name = $packages[$package]['name'];

        DB::transaction(function () use ($offer, $package, $price, $name, $contact): void {
            $invoice = Invoice::create([
                'customer_id' => $offer->customer_id,
                'status' => 'issued',
                'issued_at' => now()->toDateString(),
                'due_at' => now()->addDays(7)->toDateString(),
                'description' => "Christmas decoration for {$offer->website_url}",
                'subtotal' => $price,
                'discount' => 0,
                'tax' => 0,
                'total' => $price,
                'balance' => $price,
                'notes' => 'Ordered online from the Christmas preview page.',
            ]);

            $invoice->items()->create([
                'item_type' => 'custom',
                'description' => "Christmas website decoration - {$name} package ({$offer->website_url})",
                'quantity' => 1,
                'unit_price' => $price,
                'tax_rate' => 0,
            ]);

            $offer->forceFill([
                'package' => $package,
                'price' => $price,
                'ordered_package' => $package,
                'ordered_price' => $price,
                'order_phone' => $contact['phone'] ?? null,
                'order_email' => $contact['email'] ?? null,
                'order_note' => $contact['note'] ?? null,
                'ordered_at' => now(),
                'responded_at' => now(),
                'status' => 'accepted',
                'invoice_id' => $invoice->id,
            ])->save();
        });

        $this->notify($offer->fresh(['customer', 'invoice']));

        return $offer->fresh(['customer', 'invoice']);
    }

    /** Bank details to show the customer after ordering. */
    public function bankDetails(): array
    {
        $c = CompanySetting::query()->first();

        return array_filter([
            'Account name' => $c?->bank_account_name,
            'Bank' => $c?->bank_name,
            'Branch' => $c?->bank_branch,
            'Account number' => $c?->bank_account_number,
        ]);
    }

    private function notify(ChristmasOffer $offer): void
    {
        $name = $offer->customer->company_name ?: $offer->customer->name;
        $package = config("christmas.packages.{$offer->ordered_package}.name");
        $amount = number_format((float) $offer->ordered_price, 2);

        $staff = config('christmas.notify_email') ?: config('services.support.notify_email');
        $this->mail($staff, "🎄 New Christmas order: {$name} ({$package})",
            "{$name} ordered the {$package} package (LKR {$amount}) for {$offer->website_url}.\n"
            . "Invoice: {$offer->invoice?->number}\nPhone: {$offer->order_phone}\nEmail: {$offer->order_email}\n"
            . ($offer->order_note ? "Note: {$offer->order_note}\n" : '')
            . "\n" . url('/admin/christmas-offers'));

        $this->mail($offer->order_email, "Your Christmas order with Crow.lk ({$offer->invoice?->number})",
            "Hi {$name},\n\nThank you! We received your order for the {$package} Christmas package (LKR {$amount}).\n"
            . "Invoice {$offer->invoice?->number} is due within 7 days. We'll contact you shortly to get your website decorated.\n\nCrow.lk");
    }

    private function mail(?string $to, string $subject, string $body): void
    {
        if (! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::raw($body, fn ($m) => $m->to($to)->subject($subject));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
