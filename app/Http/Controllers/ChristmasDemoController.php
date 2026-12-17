<?php

namespace App\Http\Controllers;

use App\Models\ChristmasOffer;
use App\Services\ChristmasOfferService;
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
                "{$name} accepted the {$offer->packageConfig()['name']} Christmas package (LKR ".number_format((float) $offer->price, 2).") for {$offer->website_url}.",
                fn ($mail) => $mail->to($to)->subject("🎄 Christmas offer accepted: {$name}")
            );
        }

        return response()->json(['status' => $offer->status]);
    }
}
