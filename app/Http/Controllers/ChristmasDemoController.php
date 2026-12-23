<?php

namespace App\Http\Controllers;

use App\Models\ChristmasOffer;
use App\Services\ChristmasOfferService;
use App\Services\ChristmasOrderService;
use App\Services\PayHereService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ChristmasDemoController extends Controller
{
    public function show(Request $request, string $token, ChristmasOfferService $service)
    {
        $offer = ChristmasOffer::query()->with('customer')->where('token', $token)->firstOrFail();

        $offer->forceFill([
            'view_count' => $offer->view_count + 1,
            'first_viewed_at' => $offer->first_viewed_at ?? now(),
            'last_viewed_at' => now(),
            'status' => in_array($offer->status, ['draft', 'sent'], true) ? 'viewed' : $offer->status,
        ])->save();

        $embed = ! $request->boolean('sample') && $service->canEmbed($offer->website_url);
        $christmas = now()->setMonth(12)->setDay(25)->startOfDay();
        if ($christmas->isPast()) {
            $christmas = $christmas->addYear();
        }

        return view('christmas.demo', [
            'offer' => $offer,
            'package' => $offer->packageConfig(),
            'embed' => $embed,
            'company' => $offer->customer->company_name ?: $offer->customer->name,
            'daysLeft' => (int) now()->startOfDay()->diffInDays($christmas),
        ]);
    }

    public function sample(string $package = 'magic')
    {
        $packages = config('christmas.packages');
        $package = array_key_exists($package, $packages) ? $package : 'magic';

        $offer = new ChristmasOffer([
            'website_url' => 'https://example.com',
            'package' => $package,
            'price' => $packages[$package]['price'],
            'message' => 'Hi! We have decorated a preview of your website for Christmas. Have a look and let us know.',
            'status' => 'sent',
        ]);
        $offer->token = 'sample';
        $offer->valid_until = now()->addDays(10);

        $christmas = now()->setMonth(12)->setDay(25)->startOfDay();
        if ($christmas->isPast()) {
            $christmas = $christmas->addYear();
        }

        return view('christmas.demo', [
            'offer' => $offer,
            'package' => $offer->packageConfig(),
            'embed' => false,
            'company' => 'Sample Company',
            'daysLeft' => (int) now()->startOfDay()->diffInDays($christmas),
        ]);
    }

    public function order(Request $request, string $token, ChristmasOrderService $orders, PayHereService $payhere): JsonResponse
    {
        $data = $request->validate([
            'package' => ['required', 'in:' . implode(',', array_keys(config('christmas.packages')))],
            'payment_method' => ['required', 'in:card,bank'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:190'],
            'note' => ['nullable', 'string', 'max:1000'],
            'slip' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($data['payment_method'] === 'card' && ! $payhere->configured()) {
            return response()->json(['message' => 'Card payment is not available right now. Please choose bank deposit.'], 422);
        }

        $offer = ChristmasOffer::query()->with('customer')->where('token', $token)->firstOrFail();

        if ($request->hasFile('slip')) {
            $data['slip_path'] = $request->file('slip')->store('christmas-slips', 'public');
        }

        $offer = $orders->place($offer, $data['package'], $data);

        $response = [
            'package' => config("christmas.packages.{$offer->ordered_package}.name"),
            'amount' => number_format((float) $offer->ordered_price, 2),
            'invoice' => $offer->invoice?->number,
            'bank' => $orders->bankDetails(),
            'method' => $offer->payment_method,
        ];

        if ($offer->payment_method === 'card' && ! $offer->paid_at) {
            $response['payhere'] = $payhere->checkout($offer);
        }

        return response()->json(['order' => $response]);
    }

    /** PayHere server callback: marks the invoice paid once the signature checks out. */
    public function payhereNotify(Request $request, PayHereService $payhere, ChristmasOrderService $orders)
    {
        $d = $request->all();

        if (! $payhere->validNotification($d)) {
            return response('invalid', 400);
        }

        if ((string) ($d['status_code'] ?? '') === '2') {
            $offer = ChristmasOffer::query()->with(['customer', 'invoice'])
                ->whereHas('invoice', fn ($q) => $q->where('number', $d['order_id']))->first();

            if ($offer && abs((float) $d['payhere_amount'] - (float) $offer->ordered_price) < 0.01) {
                $orders->markPaid($offer, (string) ($d['payment_id'] ?? 'payhere'), (float) $d['payhere_amount']);
            }
        }

        return response('ok');
    }

    public function respond(Request $request, string $token): JsonResponse
    {
        $data = $request->validate(['choice' => ['required', 'in:accept,decline']]);
        $offer = ChristmasOffer::query()->with('customer')->where('token', $token)->firstOrFail();

        $offer->forceFill([
            'status' => $data['choice'] === 'accept' ? 'accepted' : 'declined',
            'responded_at' => now(),
        ])->save();

        if ($data['choice'] === 'accept' && ($to = config('christmas.notify_email'))) {
            $name = $offer->customer->company_name ?: $offer->customer->name;
            Mail::raw(
                "{$name} accepted the {$offer->packageConfig()['name']} Christmas package (LKR ".number_format($offer->displayPrice(), 2).") for {$offer->website_url}.",
                fn ($mail) => $mail->to($to)->subject("🎄 Christmas offer accepted: {$name}")
            );
        }

        return response()->json(['status' => $offer->status]);
    }
}
