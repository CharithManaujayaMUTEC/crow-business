<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmsApiClient;
use App\Models\SmsPackage;
use App\Models\SmsPackagePurchase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmsPendingPurchaseController extends Controller
{
    private function client(Request $request): SmsApiClient
    {
        $clientToken = (string) $request->header('X-Sms-Client-Token');
        $purchaseToken = (string) $request->bearerToken();
        abort_if($clientToken === '' || $purchaseToken === '', 401);
        $client = SmsApiClient::where('token_hash', hash('sha256', $clientToken))->first();
        abort_unless($client?->enabled, 403);
        $clientTokenMatches = $client->purchase_token_hash !== null
            && hash_equals($client->purchase_token_hash, hash('sha256', $purchaseToken));
        $legacyPurchaseToken = (string) config('services.sms_purchases.token');
        $legacySmsToken = (string) config('services.sms_api.token');
        $legacyPairMatches = $legacyPurchaseToken !== '' && $legacySmsToken !== ''
            && hash_equals($legacyPurchaseToken, $purchaseToken)
            && hash_equals($legacySmsToken, $clientToken);
        abort_unless($clientTokenMatches || $legacyPairMatches, 401);

        return $client;
    }

    public function store(Request $request): JsonResponse
    {
        $client = $this->client($request);
        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:255'],
            'package_id' => ['required', 'integer'],
            'buyer' => ['required', 'array'],
            'buyer.first_name' => ['required', 'string', 'max:100'],
            'buyer.last_name' => ['nullable', 'string', 'max:100'],
            'buyer.email' => ['required', 'email', 'max:255'],
            'buyer.phone' => ['nullable', 'string', 'max:30'],
        ]);
        $package = SmsPackage::whereKey($data['package_id'])->where('enabled', true)->firstOrFail();
        abort_unless(filled($package->payment_link), 422);

        $purchase = SmsPackagePurchase::firstOrCreate(['order_id' => $data['order_id']], [
            'sms_api_client_id' => $client->id,
            'package_id' => $package->id,
            'package_name' => $package->name,
            'sms_count' => $package->sms_count,
            'amount' => $package->price,
            'currency' => 'LKR',
            'payment_method' => 'payhere-link',
            'payment_status' => 'pending',
            'buyer' => $data['buyer'],
        ]);
        abort_unless($purchase->sms_api_client_id === $client->id
            && $purchase->package_id === $package->id
            && $purchase->payment_method === 'payhere-link', 409);

        return response()->json(['success' => true, 'data' => ['status' => $purchase->payment_status]], $purchase->wasRecentlyCreated ? 201 : 200);
    }

    public function show(Request $request, string $orderId): JsonResponse
    {
        $client = $this->client($request);
        $purchase = SmsPackagePurchase::withTrashed()->where('order_id', $orderId)
            ->where('sms_api_client_id', $client->id)->firstOrFail();

        return response()->json(['success' => true, 'data' => [
            'status' => $purchase->payment_status,
            'payment_id' => $purchase->payment_status === 'paid' ? $purchase->payment_id : null,
            'package_id' => $purchase->package_id,
            'sms_count' => $purchase->sms_count,
            'amount' => $purchase->amount,
            'currency' => $purchase->currency,
            'confirmed_at' => $purchase->confirmed_at?->toIso8601String(),
        ]]);
    }

    public function manualPurchases(Request $request): JsonResponse
    {
        $client = $this->client($request);
        $purchases = SmsPackagePurchase::where('sms_api_client_id', $client->id)
            ->where('payment_method', 'manual')->where('payment_status', 'paid')
            ->orderBy('id')->get();

        return response()->json(['success' => true, 'data' => $purchases->map(fn (SmsPackagePurchase $purchase): array => [
            'order_id' => $purchase->order_id,
            'package_id' => $purchase->package_id,
            'package_name' => $purchase->package_name,
            'sms_count' => $purchase->sms_count,
            'validity_days' => $purchase->validity_days,
            'amount' => $purchase->amount,
            'currency' => $purchase->currency,
            'payment_id' => $purchase->payment_id,
            'purchased_at' => $purchase->purchased_at?->toIso8601String(),
        ])->values()]);
    }
}
