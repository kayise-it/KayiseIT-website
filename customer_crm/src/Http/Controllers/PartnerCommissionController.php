<?php

namespace Kayise\CustomerCrm\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Kayise\CustomerCrm\Services\CommissionService;
use RuntimeException;

/**
 * M2M surface for Kit Accounting to report cash collection on attributed deals.
 */
class PartnerCommissionController extends Controller
{
    public function __construct(protected CommissionService $commissions)
    {
    }

    public function plan(): JsonResponse
    {
        return response()->json(['data' => $this->commissions->planPublic()]);
    }

    public function applyPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kit_invoice_id' => ['required', 'string', 'max:64'],
            'payment_amount' => ['required', 'numeric', 'min:0.01'],
            'payment_reference' => ['nullable', 'string', 'max:128'],
            'earned_at' => ['nullable', 'date'],
        ]);

        try {
            $result = $this->commissions->applyPaymentByKitInvoice(
                $validated['kit_invoice_id'],
                $validated
            );
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'No commission deal for this kit_invoice_id'], 404);
        }

        return response()->json([
            'data' => [
                'deal_id' => $result['deal']->id,
                'created' => $result['created'],
                'events' => collect($result['events'])->map(fn ($e) => [
                    'id' => $e->id,
                    'beneficiary_user_id' => $e->beneficiary_user_id,
                    'role' => $e->role,
                    'commission_amount' => (float) $e->commission_amount,
                    'status' => $e->status,
                ])->values(),
            ],
        ], $result['created'] ? 201 : 200);
    }
}
