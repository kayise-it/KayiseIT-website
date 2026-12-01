<?php

namespace Kayise\CustomerCrm\Services;

use Kayise\CustomerCrm\Models\CommissionDeal;

/**
 * Pure Kayise IT commission math: GP rates, splits, marginal accelerators, cash pro-rata.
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

    /**
     * Base share rates before accelerator (closer share may be replaced by bands).
     *
     * @return list<array{role: string, user_key: string, rate: float}>
     */
    public function baseShares(CommissionDeal $deal): array
    {
        $rates = $this->plan()['rates'] ?? [];
        $type = $deal->deal_type;
        $mode = $deal->attribution_mode;

        if ($type === CommissionDeal::TYPE_UPSELL) {
            return [[
                'role' => 'closer',
                'user_key' => 'closer_user_id',
                'rate' => (float) ($rates['upsell'] ?? 0.03),
            ]];
        }

        if ($type === CommissionDeal::TYPE_RECURRING) {
            $month = (int) ($deal->recurring_month ?? 1);
            $maxMonths = (int) ($this->plan()['recurring_months'] ?? 12);
            if ($month < 1 || $month > $maxMonths) {
                return [];
            }

            return [[
                'role' => 'closer',
                'user_key' => 'closer_user_id',
                'rate' => (float) ($rates['recurring_monthly'] ?? 0.05),
            ]];
        }

        if ($type === CommissionDeal::TYPE_STRATEGIC) {
            $min = (float) ($rates['strategic_min'] ?? 0.02);
            $max = (float) ($rates['strategic_max'] ?? 0.04);
            $rate = $deal->strategic_rate !== null
                ? (float) $deal->strategic_rate
                : $min;
            $rate = max($min, min($max, $rate));

            if ($mode === CommissionDeal::MODE_SPLIT) {
                $origin = min($rate, (float) ($rates['originator_split'] ?? 0.02));
                $closer = max(0, $rate - $origin);

                return [
                    ['role' => 'originator', 'user_key' => 'originator_user_id', 'rate' => $origin],
                    ['role' => 'closer', 'user_key' => 'closer_user_id', 'rate' => $closer],
                ];
            }

            return [[
                'role' => 'solo',
                'user_key' => 'closer_user_id',
                'rate' => $rate,
            ]];
        }

        // new_client (default)
        if ($mode === CommissionDeal::MODE_SPLIT) {
            return [
                [
                    'role' => 'originator',
                    'user_key' => 'originator_user_id',
                    'rate' => (float) ($rates['originator_split'] ?? 0.02),
                ],
                [
                    'role' => 'closer',
                    'user_key' => 'closer_user_id',
                    'rate' => (float) ($rates['closer_split'] ?? 0.03),
                ],
            ];
        }

        return [[
            'role' => 'solo',
            'user_key' => 'closer_user_id',
            'rate' => (float) ($rates['solo_new_client'] ?? 0.05),
        ]];
    }

    /**
     * Marginal accelerator: commission on incremental monthly collected GP.
     *
     * @param  list<array{up_to: ?float|int, rate: float}>  $bands
     */
    public function marginalAcceleratorCommission(float $monthlyCollectedGp, array $bands): float
    {
        if ($monthlyCollectedGp <= 0 || $bands === []) {
            return 0.0;
        }

        $remaining = $monthlyCollectedGp;
        $prevCap = 0.0;
        $commission = 0.0;

        foreach ($bands as $band) {
            $rate = (float) ($band['rate'] ?? 0);
            $upTo = $band['up_to'] ?? null;
            if ($upTo === null) {
                $slice = $remaining;
            } else {
                $bandWidth = max(0, (float) $upTo - $prevCap);
                $slice = min($remaining, $bandWidth);
                $prevCap = (float) $upTo;
            }
            if ($slice <= 0) {
                continue;
            }
            $commission += $slice * $rate;
            $remaining -= $slice;
            if ($remaining <= 0.00001) {
                break;
            }
        }

        return round($commission, 2);
    }

    /**
     * Effective closer rate for a GP slice given prior monthly collected GP.
     */
    public function closerAcceleratedRate(float $priorMonthlyGp, float $gpSlice): float
    {
        if ($gpSlice <= 0) {
            return 0.0;
        }
        $bands = $this->plan()['accelerator_bands'] ?? [];
        $before = $this->marginalAcceleratorCommission($priorMonthlyGp, $bands);
        $after = $this->marginalAcceleratorCommission($priorMonthlyGp + $gpSlice, $bands);
        $delta = $after - $before;

        return round($delta / $gpSlice, 6);
    }

    /**
     * Cash fraction of the deal that becomes commissionable.
     */
    public function collectionFraction(float $paymentAmount, float $invoiceTotal): float
    {
        if ($invoiceTotal <= 0) {
            return 0.0;
        }

        return max(0, min(1, $paymentAmount / $invoiceTotal));
    }

    /**
     * Build payable lines for one payment against a deal.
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
        float $priorCloserMonthlyCollectedGp = 0.0
    ): array {
        $invoiceTotal = (float) $deal->amount_invoiced;
        if ($invoiceTotal <= 0) {
            $invoiceTotal = (float) $deal->revenue_ex_vat;
        }
        $fraction = $this->collectionFraction($paymentAmount, $invoiceTotal);
        if ($fraction <= 0) {
            return [];
        }

        $gpSlice = round((float) $deal->gross_profit * $fraction, 2);
        if ($gpSlice <= 0) {
            return [];
        }

        $lines = [];
        $shares = $this->baseShares($deal);

        foreach ($shares as $share) {
            $userId = (int) ($deal->{$share['user_key']} ?? 0);
            if ($userId <= 0) {
                continue;
            }

            $role = $share['role'];
            $rate = (float) $share['rate'];
            $meta = ['base_rate' => $rate, 'accelerator' => false];

            if (in_array($role, ['closer', 'solo'], true)
                && in_array($deal->deal_type, [CommissionDeal::TYPE_NEW_CLIENT, CommissionDeal::TYPE_STRATEGIC], true)
            ) {
                $accelRate = $this->closerAcceleratedRate($priorCloserMonthlyCollectedGp, $gpSlice);
                if ($accelRate > 0) {
                    // Solo/new: accelerator replaces closer/solo rate; originator keeps fixed share.
                    if ($role === 'solo' || ($role === 'closer' && $deal->attribution_mode === CommissionDeal::MODE_SOLO)) {
                        $rate = $accelRate;
                        $meta['accelerator'] = true;
                        $meta['prior_monthly_gp'] = $priorCloserMonthlyCollectedGp;
                    } elseif ($role === 'closer' && $deal->attribution_mode === CommissionDeal::MODE_SPLIT) {
                        // Closer portion scales with accelerator vs base closer share of 3%.
                        $baseCloser = (float) (($this->plan()['rates']['closer_split'] ?? 0.03));
                        if ($baseCloser > 0) {
                            $rate = round($accelRate * ($baseCloser / (float) (($this->plan()['rates']['solo_new_client'] ?? 0.05))), 6);
                        }
                        $meta['accelerator'] = true;
                        $meta['prior_monthly_gp'] = $priorCloserMonthlyCollectedGp;
                        $meta['scaled_from_solo_accel'] = $accelRate;
                    }
                }
            }

            $amount = round($gpSlice * $rate, 2);
            if ($amount <= 0) {
                continue;
            }

            $lines[] = [
                'role' => $role,
                'beneficiary_user_id' => $userId,
                'rate_applied' => $rate,
                'gross_profit_slice' => $gpSlice,
                'commission_amount' => $amount,
                'metadata' => $meta,
            ];
        }

        return $lines;
    }

    /**
     * Snapshot of rates stored on the deal at create time.
     *
     * @return array<string, mixed>
     */
    public function rateSnapshot(CommissionDeal $deal): array
    {
        return [
            'deal_type' => $deal->deal_type,
            'attribution_mode' => $deal->attribution_mode,
            'shares' => $this->baseShares($deal),
            'accelerator_bands' => $this->plan()['accelerator_bands'] ?? [],
            'vat_exclusive' => (bool) ($this->plan()['vat_exclusive'] ?? true),
        ];
    }
}
