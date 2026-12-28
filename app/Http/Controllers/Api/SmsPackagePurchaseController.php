<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmsApiClient;
use App\Models\SmsPackagePurchase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmsPackagePurchaseController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $clientToken = (string) $request->header('X-Sms-Client-Token');
        abort_if($clientToken === '', 401);
        $client = SmsApiClient::where('token_hash', hash('sha256', $clientToken))->first();
        abort_unless($client?->enabled, 403, 'SMS client is unavailable.');
        $token = (string) $request->bearerToken();
        $legacyPurchaseToken = (string) config('services.sms_purchases.token');
        $legacySmsToken = (string) config('services.sms_api.token');
        $isAutomobileLegacyPair = $legacyPurchaseToken !== ''
            && $legacySmsToken !== ''
            && hash_equals($legacyPurchaseToken, $token)
            && hash_equals($legacySmsToken, $clientToken);
        $isClientPurchaseToken = $token !== ''
            && $client->purchase_token_hash !== null
            && hash_equals($client->purchase_token_hash, hash('sha256', $token));
        abort_unless($isAutomobileLegacyPair || $isClientPurchaseToken, 401);
        $data = $request->validate([
            'order_id' => 'required|string|max:255',
            'package_id' => 'required|integer|min:1',
            'package_name' => 'required|string|max:255',
            'sms_count' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0|max:9999999999.99',
            'currency' => 'required|string|size:3',
            'payment_id' => 'required|string|max:255',
            'payment_method' => 'required|string|max:255|not_in:payhere-simulate',
            'purchased_at' => 'required|date',
            'buyer' => 'required|array:first_name,last_name,email,phone,address,city,country',
            'buyer.first_name' => 'required|string|max:100',
            'buyer.last_name' => 'nullable|string|max:100',
            'buyer.email' => 'required|email|max:255',
            'buyer.phone' => 'nullable|string|max:30',
            'buyer.address' => 'nullable|string|max:255',
            'buyer.city' => 'nullable|string|max:100',
            'buyer.country' => 'nullable|string|max:100',
        ]);
        $data['sms_api_client_id'] = $client->id;
        // Unique keys make retries safe, including concurrent deliveries.
        try {
            $purchase = SmsPackagePurchase::firstOrCreate(['order_id' => $data['order_id']], $data);
        } catch (\Illuminate\Database\UniqueConstraintViolationException) {
            abort(409, 'Payment reference already belongs to another order.');
        }
        abort_unless(
            $purchase->payment_id === $data['payment_id']
            && $purchase->package_id == $data['package_id']
            && $purchase->package_name === $data['package_name']
            && $purchase->sms_count == $data['sms_count']
            && $purchase->currency === $data['currency']
            && $purchase->amount === number_format((float) $data['amount'], 2, '.', '')
            && $purchase->sms_api_client_id === $client->id
            && $purchase->payment_method === $data['payment_method']
            && $purchase->buyer === $data['buyer'],
            409, 'Order already exists with different purchase details.'
        );

        return response()->json(['success' => true, 'data' => ['id' => $purchase->id]], $purchase->wasRecentlyCreated ? 201 : 200);
    }
}
