<?php

namespace Kayise\CustomerCrm\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Kayise\CustomerCrm\Models\CommissionDeal;
use Kayise\CustomerCrm\Models\CommissionEvent;
use Kayise\CustomerCrm\Models\Customer;
use RuntimeException;

class CommissionService
{
    public function __construct(protected CommissionCalculator $calculator)
    {
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function createDeal(array $payload, ?int $actorId = null): CommissionDeal
    {
        $customer = Customer::query()->findOrFail((int) $payload['customer_id']);

        $revenue = (float) ($payload['revenue_ex_vat'] ?? 0);
        $cost = (float) ($payload['delivery_cost'] ?? 0);
        $gp = array_key_exists('gross_profit', $payload)
            ? (float) $payload['gross_profit']
            : $this->calculator->grossProfit($revenue, $cost);

        $dealType = (string) ($payload['deal_type'] ?? $this->inferDealType($customer));
        $mode = (string) ($payload['attribution_mode'] ?? CommissionDeal::MODE_SOLO);

        $closerId = (int) ($payload['closer_user_id']
            ?? $customer->owner_user_id
            ?? $actorId
            ?? 0);
        $originatorId = (int) ($payload['originator_user_id'] ?? $closerId);

        if ($mode === CommissionDeal::MODE_SOLO) {
            $originatorId = $closerId;
        }

        if ($closerId <= 0) {
            throw new RuntimeException('closer_user_id is required');
        }

        $invoiceTotal = (float) ($payload['amount_invoiced'] ?? $revenue);
        $recurringMonth = isset($payload['recurring_month']) ? (int) $payload['recurring_month'] : null;
        $tailRate = $this->tailRateFor($gp, $payload['strategic_rate'] ?? null);
        $this->assertRecurringBaseline($recurringMonth, $payload['baseline_monthly_gp'] ?? null);

        $deal = new CommissionDeal([
            'customer_id' => $customer->id,
            'deal_type' => $dealType,
            'attribution_mode' => $mode,
            'originator_user_id' => $originatorId ?: null,
            'closer_user_id' => $closerId,
            'title' => $payload['title'] ?? ($customer->displayName().' deal'),
            'kit_invoice_id' => $payload['kit_invoice_id'] ?? null,
            'external_reference' => $payload['external_reference'] ?? null,
            'revenue_ex_vat' => $revenue,
            'delivery_cost' => $cost,
            'gross_profit' => $gp,
            'strategic_rate' => $tailRate,
            'recurring_month' => $recurringMonth,
            'deal_date' => $payload['deal_date'] ?? now()->toDateString(),
            'status' => CommissionDeal::STATUS_OPEN,
            'amount_invoiced' => $invoiceTotal,
            'amount_collected' => 0,
            'created_by_user_id' => $actorId,
            'notes' => $payload['notes'] ?? null,
        ]);

        $snapshot = $this->calculator->rateSnapshot($deal);
        if (array_key_exists('baseline_monthly_gp', $payload) && $payload['baseline_monthly_gp'] !== null) {
            $snapshot['baseline_monthly_gp'] = round((float) $payload['baseline_monthly_gp'], 2);
        }
        $deal->rate_snapshot = $snapshot;
        $deal->save();

        return $deal->fresh(['customer', 'events']);
    }

    /**
     * Apply a client payment → create payable commission events (idempotent by payment_reference).
     *
     * @param  array<string, mixed>  $payload
     * @return array{deal: CommissionDeal, events: list<CommissionEvent>, created: bool}
     */
    public function applyPayment(int $dealId, array $payload): array
    {
        return DB::transaction(function () use ($dealId, $payload) {
            /** @var CommissionDeal $deal */
            $deal = CommissionDeal::query()->lockForUpdate()->findOrFail($dealId);

            if ($deal->status === CommissionDeal::STATUS_CANCELLED) {
                throw new RuntimeException('Deal is cancelled');
            }

            $paymentAmount = (float) ($payload['payment_amount'] ?? 0);
            if ($paymentAmount <= 0) {
                throw new RuntimeException('payment_amount must be positive');
            }

            $reference = (string) ($payload['payment_reference'] ?? '');
            if ($reference === '') {
                $reference = 'pay_'.uniqid('', true);
            }

            $existing = CommissionEvent::query()
                ->where('deal_id', $deal->id)
                ->where('payment_reference', $reference)
                ->get();

            if ($existing->isNotEmpty()) {
                return [
                    'deal' => $deal->fresh(['events', 'customer']),
                    'events' => $existing->all(),
                    'created' => false,
                ];
            }

            $remaining = max(0, (float) $deal->amount_invoiced - (float) $deal->amount_collected);
            if ($paymentAmount > $remaining + 0.01) {
                throw new RuntimeException('payment_amount exceeds remaining invoice balance');
            }

            if ((int) $deal->recurring_month > (int) ($this->calculator->plan()['recurring_months'] ?? 12)
                && $this->calculator->baselineMonthlyGp($deal) === null
            ) {
                throw new RuntimeException('From month 13, set baseline_monthly_gp to the average monthly gross profit of the first 12 months.');
            }

            $lines = $this->calculator->linesForPayment(
                $deal,
                $paymentAmount,
                $this->priorCommissionableGp((int) $deal->id)
            );
            $events = [];
            $earnedAt = isset($payload['earned_at'])
                ? \Carbon\Carbon::parse($payload['earned_at'])
                : now();

            foreach ($lines as $line) {
                $events[] = CommissionEvent::query()->create([
                    'deal_id' => $deal->id,
                    'beneficiary_user_id' => $line['beneficiary_user_id'],
                    'role' => $line['role'],
                    'payment_reference' => $reference,
                    'payment_amount' => $paymentAmount,
                    'gross_profit_slice' => $line['gross_profit_slice'],
                    'rate_applied' => $line['rate_applied'],
                    'commission_amount' => $line['commission_amount'],
                    'status' => CommissionEvent::STATUS_PAYABLE,
                    'earned_at' => $earnedAt,
                    'metadata' => $line['metadata'],
                ]);
            }

            $deal->amount_collected = round((float) $deal->amount_collected + $paymentAmount, 2);
            if ($deal->amount_collected + 0.01 >= (float) $deal->amount_invoiced) {
                $deal->status = CommissionDeal::STATUS_CLOSED;
            }
            $deal->save();

            return [
                'deal' => $deal->fresh(['events', 'customer']),
                'events' => $events,
                'created' => true,
            ];
        });
    }

    /**
     * Find deal by Kit invoice id and apply payment (partner / Kit hook).
     *
     * @param  array<string, mixed>  $payload
     * @return array{deal: CommissionDeal, events: list<CommissionEvent>, created: bool}
     */
    public function applyPaymentByKitInvoice(string $kitInvoiceId, array $payload): array
    {
        $deal = CommissionDeal::query()
            ->where('kit_invoice_id', $kitInvoiceId)
            ->where('status', '!=', CommissionDeal::STATUS_CANCELLED)
            ->orderByDesc('id')
            ->firstOrFail();

        return $this->applyPayment((int) $deal->id, $payload);
    }

    public function cancelDeal(int $dealId, ?int $actorId = null): CommissionDeal
    {
        $deal = CommissionDeal::query()->findOrFail($dealId);
        $deal->status = CommissionDeal::STATUS_CANCELLED;
        $deal->save();

        CommissionEvent::query()
            ->where('deal_id', $deal->id)
            ->where('status', CommissionEvent::STATUS_PAYABLE)
            ->update(['status' => CommissionEvent::STATUS_CLAWED_BACK]);

        return $deal->fresh(['events']);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function listDeals(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $q = CommissionDeal::query()->with(['customer'])->orderByDesc('id');

        if (! empty($filters['customer_id'])) {
            $q->where('customer_id', (int) $filters['customer_id']);
        }
        if (! empty($filters['deal_type'])) {
            $q->where('deal_type', $filters['deal_type']);
        }
        if (! empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }
        if (! empty($filters['closer_user_id'])) {
            $q->where('closer_user_id', (int) $filters['closer_user_id']);
        }
        if (! empty($filters['beneficiary_user_id'])) {
            $uid = (int) $filters['beneficiary_user_id'];
            $q->where(function ($inner) use ($uid) {
                $inner->where('closer_user_id', $uid)->orWhere('originator_user_id', $uid);
            });
        }

        return $q->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function listEvents(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $q = CommissionEvent::query()->with(['deal.customer'])->orderByDesc('earned_at');

        if (! empty($filters['beneficiary_user_id'])) {
            $q->where('beneficiary_user_id', (int) $filters['beneficiary_user_id']);
        }
        if (! empty($filters['deal_id'])) {
            $q->where('deal_id', (int) $filters['deal_id']);
        }
        if (! empty($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->paginate($perPage);
    }

    /**
     * @return array<string, mixed>
     */
    public function summaryForUser(int $userId): array
    {
        $payable = (float) CommissionEvent::query()
            ->where('beneficiary_user_id', $userId)
            ->where('status', CommissionEvent::STATUS_PAYABLE)
            ->sum('commission_amount');

        $paid = (float) CommissionEvent::query()
            ->where('beneficiary_user_id', $userId)
            ->where('status', CommissionEvent::STATUS_PAID)
            ->sum('commission_amount');

        $monthStart = now()->startOfMonth();
        $earnedThisMonth = (float) CommissionEvent::query()
            ->where('beneficiary_user_id', $userId)
            ->where('status', '!=', CommissionEvent::STATUS_CLAWED_BACK)
            ->where('earned_at', '>=', $monthStart)
            ->sum('commission_amount');

        return [
            'beneficiary_user_id' => $userId,
            'payable' => round($payable, 2),
            'paid' => round($paid, 2),
            'earned_this_month' => round($earnedThisMonth, 2),
            'plan' => [
                'gp_bands' => $this->calculator->plan()['gp_bands'] ?? [],
                'tail_rates' => $this->calculator->plan()['tail_rates'] ?? [],
                'large_deal_gp' => $this->calculator->largeDealGp(),
                'split' => $this->calculator->splitShares(),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function planPublic(): array
    {
        $plan = $this->calculator->plan();

        return [
            'currency' => $plan['currency'] ?? 'ZAR',
            'vat_exclusive' => (bool) ($plan['vat_exclusive'] ?? true),
            'gp_bands' => $plan['gp_bands'] ?? [],
            'tail_rates' => $plan['tail_rates'] ?? [],
            'large_deal_gp' => $plan['large_deal_gp'] ?? 250000,
            'split' => $plan['split'] ?? [],
            'recurring_months' => $plan['recurring_months'] ?? 12,
            'profit_pool' => $plan['profit_pool'] ?? [],
            'deal_types' => $plan['deal_types'] ?? [],
            'attribution_modes' => $plan['attribution_modes'] ?? [],
            'rules' => [
                'base' => 'Commission is calculated on verified gross profit (client payments minus direct delivery costs, refunds, discounts, chargebacks and project expenses), never on revenue.',
                'cash' => 'Commission becomes payable only when client payment is applied. Each payment fills the deal bands in order.',
                'bands' => 'First R20,000 at 15%, then to R45,000 at 10%, then to R250,000 at 12%. Each rate applies only to the amount inside that band.',
                'tail' => 'Above R250,000 gross profit the quotation states 5% (originated and closed), 4% (led with company support) or 3% (company or director lead) before it is issued.',
                'split' => '60% to the person who led the deal and 40% to the salesperson who assisted. A person who brings and closes alone keeps the full commission.',
                'recurring' => 'The first 12 months are commissioned in full. From month 13, only the increase above the first year\'s average month is commissioned, in the same bands.',
                'one_deal' => 'Related invoices, phases and a renewal of the same contract are one deal. Bands do not restart.',
            ],
        ];
    }

    protected function inferDealType(Customer $customer): string
    {
        $priorDeals = CommissionDeal::query()
            ->where('customer_id', $customer->id)
            ->where('status', '!=', CommissionDeal::STATUS_CANCELLED)
            ->exists();

        if ($priorDeals || $customer->isConvertedClient()) {
            return CommissionDeal::TYPE_UPSELL;
        }

        return CommissionDeal::TYPE_NEW_CLIENT;
    }

    /**
     * Gross profit above R250,000 needs the rate written on the quotation.
     */
    protected function tailRateFor(float $grossProfit, mixed $rate): ?float
    {
        if ($rate === null || $rate === '') {
            if ($grossProfit > $this->calculator->largeDealGp()) {
                throw new RuntimeException('A deal with gross profit above R250,000 needs the written rate of 3%, 4% or 5% from the quotation.');
            }

            return null;
        }

        $canonical = $this->calculator->canonicalTailRate((float) $rate);
        if ($canonical === null) {
            throw new RuntimeException('The rate above R250,000 must be 5%, 4% or 3%, as written on the quotation.');
        }

        return $canonical;
    }

    protected function assertRecurringBaseline(?int $recurringMonth, mixed $baseline): void
    {
        $maxMonths = (int) ($this->calculator->plan()['recurring_months'] ?? 12);
        if ($recurringMonth !== null && $recurringMonth > $maxMonths && ($baseline === null || $baseline === '')) {
            throw new RuntimeException('From month 13, set baseline_monthly_gp to the average monthly gross profit of the first 12 months.');
        }
    }

    /**
     * Gross profit on this deal that has already filled the bands.
     * Split deals store the same slice on the lead and the assistant, so only the lead row is counted.
     */
    protected function priorCommissionableGp(int $dealId): float
    {
        $sum = CommissionEvent::query()
            ->where('deal_id', $dealId)
            ->whereIn('role', ['solo', 'closer'])
            ->where('status', '!=', CommissionEvent::STATUS_CLAWED_BACK)
            ->sum('gross_profit_slice');

        return (float) $sum;
    }
}
