<?php

namespace Kayise\CustomerCrm\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

/**
 * Signed webhooks from Kit (and peers). Verifies X-Kayise-Signature HMAC-SHA256.
 */
class PartnerWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $secret = (string) config('customer_crm.webhooks.secret', '');
        if ($secret === '') {
            return response()->json(['message' => 'Webhook not configured'], 503);
        }

        $raw = $request->getContent();
        $sig = (string) $request->header('X-Kayise-Signature', '');
        $expected = hash_hmac('sha256', $raw, $secret);
        if ($sig === '' || ! hash_equals($expected, $sig)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $payload = json_decode($raw, true);
        if (! is_array($payload)) {
            return response()->json(['message' => 'Invalid JSON'], 400);
        }

        $type = (string) ($payload['type'] ?? $request->header('X-Kayise-Event', ''));
        Log::info('customer_crm.webhook', [
            'type' => $type,
            'id' => $payload['id'] ?? null,
        ]);

        if ($type === 'invoice.paid') {
            // Commission cash application continues via M2M POST /commission/payments
            // with full GP payload; this event is an async signal for CRM listeners.
            return response()->json([
                'ok' => true,
                'received' => 'invoice.paid',
                'invoice_id' => data_get($payload, 'data.invoice_id'),
            ]);
        }

        return response()->json(['ok' => true, 'received' => $type ?: 'unknown']);
    }
}
