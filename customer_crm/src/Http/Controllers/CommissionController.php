<?php

namespace Kayise\CustomerCrm\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Kayise\CustomerCrm\Models\CommissionDeal;
use Kayise\CustomerCrm\Services\CommissionService;
use RuntimeException;

class CommissionController extends Controller
{
    public function __construct(protected CommissionService $commissions)
    {
    }

    public function plan(Request $request): JsonResponse
    {
        $this->authorizeClients($request);

        return response()->json(['data' => $this->commissions->planPublic()]);
    }

    public function mySummary(Request $request): JsonResponse
    {
        $this->authorizeClients($request);
        $userId = (int) $request->user()->id;

        return response()->json(['data' => $this->commissions->summaryForUser($userId)]);
    }

    public function indexDeals(Request $request): JsonResponse
    {
        $this->authorizeClients($request);

        $filters = $request->only(['customer_id', 'deal_type', 'status', 'closer_user_id']);
        if (! $request->user()->hasStaffPermission('clients.update')) {
            $filters['beneficiary_user_id'] = (int) $request->user()->id;
        }

        $page = $this->commissions->listDeals($filters, $this->perPage($request));

        return response()->json([
            'data' => collect($page->items())->map(fn ($d) => $this->dealArray($d))->values(),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
            ],
        ]);
    }

    public function storeDeal(Request $request): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:clients,id'],
            'deal_type' => ['nullable', Rule::in(config('customer_crm.commission.deal_types', []))],
            'attribution_mode' => ['nullable', Rule::in(config('customer_crm.commission.attribution_modes', []))],
            'originator_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'closer_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'kit_invoice_id' => ['nullable', 'string', 'max:64'],
            'external_reference' => ['nullable', 'string', 'max:128'],
            'revenue_ex_vat' => ['required', 'numeric', 'min:0'],
            'delivery_cost' => ['required', 'numeric', 'min:0'],
            'gross_profit' => ['nullable', 'numeric', 'min:0'],
            'strategic_rate' => ['nullable', 'numeric', 'min:0.03', 'max:0.05'],
            'recurring_month' => ['nullable', 'integer', 'min:1', 'max:120'],
            'baseline_monthly_gp' => ['nullable', 'numeric', 'min:0'],
            'deal_date' => ['nullable', 'date'],
            'amount_invoiced' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            $deal = $this->commissions->createDeal($validated, (int) $request->user()->id);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['data' => $this->dealArray($deal)], 201);
    }

    public function showDeal(Request $request, int $id): JsonResponse
    {
        $this->authorizeClients($request);

        $deal = CommissionDeal::query()->with(['customer', 'events'])->findOrFail($id);
        $this->authorizeDealView($request, $deal);

        return response()->json(['data' => $this->dealArray($deal, true)]);
    }

    public function applyPayment(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'payment_amount' => ['required', 'numeric', 'min:0.01'],
            'payment_reference' => ['nullable', 'string', 'max:128'],
            'earned_at' => ['nullable', 'date'],
        ]);

        try {
            $result = $this->commissions->applyPayment($id, $validated);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'data' => [
                'deal' => $this->dealArray($result['deal'], true),
                'events' => collect($result['events'])->map(fn ($e) => $this->eventArray($e))->values(),
                'created' => $result['created'],
            ],
        ], $result['created'] ? 201 : 200);
    }

    public function cancelDeal(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $deal = $this->commissions->cancelDeal($id, (int) $request->user()->id);

        return response()->json(['data' => $this->dealArray($deal, true)]);
    }

    public function indexEvents(Request $request): JsonResponse
    {
        $this->authorizeClients($request);

        $filters = $request->only(['deal_id', 'status']);
        if (! $request->user()->hasStaffPermission('clients.update')
            || ! $request->boolean('all')
        ) {
            $filters['beneficiary_user_id'] = (int) $request->user()->id;
        } elseif ($request->filled('beneficiary_user_id')) {
            $filters['beneficiary_user_id'] = (int) $request->query('beneficiary_user_id');
        }

        $page = $this->commissions->listEvents($filters, $this->perPage($request));

        return response()->json([
            'data' => collect($page->items())->map(fn ($e) => $this->eventArray($e))->values(),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function dealArray(CommissionDeal $deal, bool $withEvents = false): array
    {
        $data = [
            'id' => $deal->id,
            'customer_id' => $deal->customer_id,
            'customer_name' => optional($deal->customer)->displayName(),
            'deal_type' => $deal->deal_type,
            'attribution_mode' => $deal->attribution_mode,
            'originator_user_id' => $deal->originator_user_id,
            'closer_user_id' => $deal->closer_user_id,
            'title' => $deal->title,
            'kit_invoice_id' => $deal->kit_invoice_id,
            'external_reference' => $deal->external_reference,
            'revenue_ex_vat' => (float) $deal->revenue_ex_vat,
            'delivery_cost' => (float) $deal->delivery_cost,
            'gross_profit' => (float) $deal->gross_profit,
            'strategic_rate' => $deal->strategic_rate !== null ? (float) $deal->strategic_rate : null,
            'recurring_month' => $deal->recurring_month,
            'deal_date' => optional($deal->deal_date)->toDateString(),
            'status' => $deal->status,
            'amount_invoiced' => (float) $deal->amount_invoiced,
            'amount_collected' => (float) $deal->amount_collected,
            'collection_pct' => (float) $deal->amount_invoiced > 0
                ? round(((float) $deal->amount_collected / (float) $deal->amount_invoiced) * 100, 2)
                : 0,
            'rate_snapshot' => $deal->rate_snapshot,
            'notes' => $deal->notes,
            'created_at' => optional($deal->created_at)->toIso8601String(),
        ];

        if ($withEvents && $deal->relationLoaded('events')) {
            $data['events'] = $deal->events->map(fn ($e) => $this->eventArray($e))->values();
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    protected function eventArray($event): array
    {
        return [
            'id' => $event->id,
            'deal_id' => $event->deal_id,
            'beneficiary_user_id' => $event->beneficiary_user_id,
            'role' => $event->role,
            'payment_reference' => $event->payment_reference,
            'payment_amount' => (float) $event->payment_amount,
            'gross_profit_slice' => (float) $event->gross_profit_slice,
            'rate_applied' => (float) $event->rate_applied,
            'commission_amount' => (float) $event->commission_amount,
            'status' => $event->status,
            'earned_at' => optional($event->earned_at)->toIso8601String(),
            'metadata' => $event->metadata,
        ];
    }

    protected function authorizeDealView(Request $request, CommissionDeal $deal): void
    {
        if ($request->user()->hasStaffPermission('clients.update')) {
            return;
        }
        $uid = (int) $request->user()->id;
        abort_unless(
            (int) $deal->closer_user_id === $uid || (int) $deal->originator_user_id === $uid,
            403,
            'Forbidden'
        );
    }

    protected function perPage(Request $request): int
    {
        return min(max((int) $request->query('per_page', 15), 1), 50);
    }

    protected function authorizeClients(Request $request): void
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user && $user->canAccessClients(), 403, 'Forbidden');
    }

    protected function authorizePermission(Request $request, string $permission): void
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user && $user->hasStaffPermission($permission), 403, 'Forbidden');
    }
}
