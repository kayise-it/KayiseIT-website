<?php

namespace Kayise\CustomerCrm\Services;

use Kayise\CustomerCrm\Models\CommissionDeal;

/**
 * Kayise IT commission on collected gross profit.
 *
 * Marginal bands fill in order on one deal: 15% / 10% / 12%, then a written
 * 3%, 4% or 5% on gross profit above R250,000. A split pays 60% to the person
 * who led the deal and 40% to the person who assisted.
 */
class CommissionCalculator
{
    /**
     * @return array<string, mixed>
     */
    public function plan(): array
    {
        return (array) config('customer_crm.commission', []);
    }

    public function grossProfit(float $revenueExVat, float $deliveryCost): float
    {
        return round(max(0, $revenueExVat - $deliveryCost), 2);
    }

    public function largeDealGp(): float
    {
        return (float) ($this->plan()['large_deal_gp'] ?? 250000);
    }

    /**
     * @return list<float>
     */
    public function tailRates(): array
    {
        $rates = $this->plan()['tail_rates'] ?? [];

        return [
            (float) ($rates['originated'] ?? 0.05),
            (float) ($rates['led'] ?? 0.04),
            (float) ($rates['company'] ?? 0.03),
        ];
    }

    public function canonicalTailRate(?float $rate): ?float
    {
        if ($rate === null) {
            return null;
        }

        foreach ($this->tailRates() as $allowed) {
            if (abs($rate - $allowed) < 0.0001) {
                return $allowed;
            }
        }

        return null;
    }

    /**
     * Rate on gross profit above the large-deal line.
     * An explicit quotation rate wins. Otherwise a solo close is 5%, a led
     * deal with an assistant is 4%, and a company or strategic deal is 3%.
     */
    public function tailRate(CommissionDeal $deal): float
    {
        $written = $this->canonicalTailRate(
            $deal->strategic_rate !== null ? (float) $deal->strategic_rate : null
        );
        if ($written !== null) {
            return $written;
        }

        if ($deal->deal_type === CommissionDeal::TYPE_STRATEGIC) {
            return (float) ($this->plan()['tail_rates']['company'] ?? 0.03);
        }

        if ($deal->attribution_mode === CommissionDeal::MODE_SPLIT) {
            return (float) ($this->plan()['tail_rates']['led'] ?? 0.04);
        }

        return (float) ($this->plan()['tail_rates']['originated'] ?? 0.05);
    }

    /**
     * Commission on gross profit from zero up to $gp, before any team split.
     */
    public function commissionUpTo(float $gp, float $tailRate): float
    {
        if ($gp <= 0) {
            return 0.0;
        }

        $remaining = $gp;
        $prev = 0.0;
        $commission = 0.0;

        foreach ($this->plan()['gp_bands'] ?? [] as $band) {
            $cap = $band['up_to'] ?? null;
            $rate = (float) ($band['rate'] ?? 0);
            if ($cap === null) {
                $slice = $remaining;
            } else {
                $slice = min($remaining, max(0, (float) $cap - $prev));
                $prev = (float) $cap;
            }
            if ($slice > 0) {
                $commission += $slice * $rate;
                $remaining -= $slice;
            }
            if ($remaining <= 0.00001 || $cap === null) {
                break;
            }
        }

        if ($remaining > 0.00001) {
            $commission += $remaining * $tailRate;
        }

        return $commission;
    }

    /**
     * Commission on the slice of deal gross profit between two collected totals.
     */
    public function commissionBetween(float $fromGp, float $toGp, float $tailRate): float
    {
        if ($toGp <= $fromGp) {
            return 0.0;
        }

        return round($this->commissionUpTo($toGp, $tailRate) - $this->commissionUpTo($fromGp, $tailRate), 2);
    }

    /**
     * From month 13, only growth above the first year's average month is commissionable.
     */
    public function growthSlice(float $monthGp, float $baselineMonthlyGp): float
    {
        return round(max(0, $monthGp - max(0, $baselineMonthlyGp)), 2);
    }

    public function collectionFraction(float $paymentAmount, float $invoiceTotal): float
    {
        if ($invoiceTotal <= 0) {
            return 0.0;
        }

        return max(0, min(1, $paymentAmount / $invoiceTotal));
    }

    public function baselineMonthlyGp(CommissionDeal $deal): ?float
    {
        $snapshot = is_array($deal->rate_snapshot) ? $deal->rate_snapshot : [];
        if (! array_key_exists('baseline_monthly_gp', $snapshot) || $snapshot['baseline_monthly_gp'] === null) {
            return null;
        }

        return (float) $snapshot['baseline_monthly_gp'];
    }

    /**
     * @return array{lead: float, support: float}
     */
    public function splitShares(): array
    {
        $split = $this->plan()['split'] ?? [];

        return [
            'lead' => (float) ($split['lead'] ?? 0.60),
            'support' => (float) ($split['support'] ?? 0.40),
        ];
    }

    /**
     * Payable lines for one cleared payment.
     *
     * $priorCommissionableGp is gross profit on this deal that has already
     * been commissioned. Bands continue from there. They do not restart.
     *
     * @return list<array{
     *   role: string,
     *   beneficiary_user_id: int,
     *   rate_applied: float,
     *   gross_profit_slice: float,
     *   commission_amount: float,
     *   metadata: array<string, mixed>
     * }>
     */
    public function linesForPayment(
        CommissionDeal $deal,
        float $paymentAmount,
        float $priorCommissionableGp = 0.0
    ): array {
        $invoiceTotal = (float) $deal->amount_invoiced;
        if ($invoiceTotal <= 0) {
            $invoiceTotal = (float) $deal->revenue_ex_vat;
        }
        $fraction = $this->collectionFraction($paymentAmount, $invoiceTotal);
        if ($fraction <= 0) {
            return [];
        }

        $slice = round((float) $deal->gross_profit * $fraction, 2);
        if ($slice <= 0) {
            return [];
        }

        $recurringMonth = (int) ($deal->recurring_month ?? 0);
        $maxMonths = (int) ($this->plan()['recurring_months'] ?? 12);
        $growthOnly = false;
        if ($deal->deal_type === CommissionDeal::TYPE_RECURRING && $recurringMonth > $maxMonths) {
            $baseline = $this->baselineMonthlyGp($deal);
            if ($baseline === null) {
                return [];
            }
            $slice = $this->growthSlice($slice, $baseline);
            $growthOnly = true;
            if ($slice <= 0) {
                return [];
            }
        }

        $tail = $this->tailRate($deal);
        $from = max(0, $priorCommissionableGp);
        $commission = $this->commissionBetween($from, $from + $slice, $tail);
        if ($commission <= 0) {
            return [];
        }

        $blended = round($commission / $slice, 6);
        $beneficiaries = $this->beneficiaries($deal, $commission);
        $lines = [];

        foreach ($beneficiaries as $beneficiary) {
            $lines[] = [
                'role' => $beneficiary['role'],
                'beneficiary_user_id' => $beneficiary['user_id'],
                'rate_applied' => round($blended * $beneficiary['share'], 6),
                'gross_profit_slice' => $slice,
                'commission_amount' => $beneficiary['amount'],
                'metadata' => [
                    'tail_rate' => $tail,
                    'prior_commissionable_gp' => round($from, 2),
                    'blended_rate' => $blended,
                    'share' => $beneficiary['share'],
                    'growth_only' => $growthOnly,
                ],
            ];
        }

        return $lines;
    }

    /**
     * @return list<array{role: string, user_id: int, share: float, amount: float}>
     */
    public function beneficiaries(CommissionDeal $deal, float $commission): array
    {
        $leadId = (int) ($deal->closer_user_id ?? 0);
        $supportId = (int) ($deal->originator_user_id ?? 0);
        $shares = $this->splitShares();

        if ($deal->attribution_mode === CommissionDeal::MODE_SPLIT && $supportId > 0 && $supportId !== $leadId && $leadId > 0) {
            $leadAmount = round($commission * $shares['lead'], 2);

            return [
                [
                    'role' => 'closer',
                    'user_id' => $leadId,
                    'share' => $shares['lead'],
                    'amount' => $leadAmount,
                ],
                [
                    'role' => 'originator',
                    'user_id' => $supportId,
                    'share' => $shares['support'],
                    'amount' => round($commission - $leadAmount, 2),
                ],
            ];
        }

        if ($leadId <= 0) {
            return [];
        }

        return [[
            'role' => 'solo',
            'user_id' => $leadId,
            'share' => 1.0,
            'amount' => round($commission, 2),
        ]];
    }

    /**
     * @return array<string, mixed>
     */
    public function rateSnapshot(CommissionDeal $deal): array
    {
        return [
            'deal_type' => $deal->deal_type,
            'attribution_mode' => $deal->attribution_mode,
            'tail_rate' => $this->tailRate($deal),
            'gp_bands' => $this->plan()['gp_bands'] ?? [],
            'large_deal_gp' => $this->largeDealGp(),
            'split' => $this->splitShares(),
            'recurring_months' => (int) ($this->plan()['recurring_months'] ?? 12),
            'vat_exclusive' => (bool) ($this->plan()['vat_exclusive'] ?? true),
        ];
    }
}
