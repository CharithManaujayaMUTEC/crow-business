<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmsApiClient;
use App\Services\Sms\NotifySmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmsSendController extends Controller
{
    public function store(Request $request, NotifySmsService $sms): JsonResponse
    {
        $token = (string) $request->bearerToken();
        abort_if($token === '', 401);

        $client = SmsApiClient::query()
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if ($client) {
            abort_unless($client->enabled && filled($client->sender_id), 403);
            $senderId = $client->sender_id;
        } else {
            // Temporary compatibility for the existing single application token.
            $legacyToken = (string) config('services.sms_api.token');
            abort_unless($legacyToken !== '' && hash_equals($legacyToken, $token), 401);
            $senderId = null; // SMS Settings supplies the legacy sender ID.
        }

        $data = $request->validate([
            'to' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s\-]{9,20}$/'],
            'message' => 'required|string|max:1000',
            // Accepted for compatibility, but never trusted for sender selection.
            'sender_id' => 'nullable|string|max:11',
        ]);

        $log = $sms->sendToPhone(phone: $data['to'], message: $data['message'], type: 'api', senderId: $senderId, smsApiClientId: $client?->id);

        return match ($log->status) {
            'sent' => response()->json(['success' => true, 'data' => ['id' => $log->id, 'status' => 'sent']]),
            'disabled' => response()->json(['success' => false, 'message' => 'SMS sending is disabled in CrowDesk SMS Settings.', 'data' => ['id' => $log->id]], 503),
            default => response()->json(['success' => false, 'message' => 'notify.lk did not accept the SMS.', 'data' => ['id' => $log->id]], 502),
        };
    }
}
