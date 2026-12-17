<?php

namespace Tests\Unit;

use Kayise\CustomerCrm\Models\CommissionDeal;
use Kayise\CustomerCrm\Services\CommissionCalculator;
use Tests\TestCase;

class CommissionCalculatorTest extends TestCase
{
    private function calculator(): CommissionCalculator
    {
        return $this->app->make(CommissionCalculator::class);
    }

    private function deal(array $over = []): CommissionDeal
    {
        return new CommissionDeal(array_merge([
            'deal_type' => CommissionDeal::TYPE_NEW_CLIENT,
            'attribution_mode' => CommissionDeal::MODE_SOLO,
            'closer_user_id' => 7,
            'originator_user_id' => 7,
            'revenue_ex_vat' => 100000,
            'delivery_cost' => 0,
            'gross_profit' => 100000,
            'amount_invoiced' => 100000,
            'amount_collected' => 0,
            'strategic_rate' => null,
        ], $over));
    }

    public function test_worked_examples_match_the_contract(): void
    {
        $calc = $this->calculator();

        $this->assertSame(5500.0, $calc->commissionBetween(0, 45000, 0.05));
        $this->assertSame(12100.0, $calc->commissionBetween(0, 100000, 0.05));
        $this->assertSame(30100.0, $calc->commissionBetween(0, 250000, 0.05));
        $this->assertSame(317600.0, $calc->commissionBetween(0, 6000000, 0.05));
        $this->assertSame(260100.0, $calc->commissionBetween(0, 6000000, 0.04));
        $this->assertSame(202600.0, $calc->commissionBetween(0, 6000000, 0.03));
    }

    public function test_a_second_payment_continues_the_bands(): void
    {
        $calc = $this->calculator();
        $first = $calc->commissionBetween(0, 50000, 0.05);
        $second = $calc->commissionBetween(50000, 100000, 0.05);

        $this->assertSame(6100.0, $first);
        $this->assertSame(6000.0, $second);
        $this->assertSame(12100.0, round($first + $second, 2));
    }

    public function test_crossing_r250000_keeps_the_commission_already_earned(): void
    {
        $calc = $this->calculator();
        $atCap = $calc->commissionBetween(0, 250000, 0.03);
        $oneRandOver = $calc->commissionBetween(0, 250001, 0.03);

        $this->assertSame(30100.0, $atCap);
        $this->assertGreaterThan($atCap, $oneRandOver);
    }

    public function test_split_pays_sixty_to_the_lead_and_forty_to_the_assistant(): void
    {
        $calc = $this->calculator();
        $deal = $this->deal([
            'attribution_mode' => CommissionDeal::MODE_SPLIT,
            'originator_user_id' => 3,
            'closer_user_id' => 7,
            'gross_profit' => 100000,
            'revenue_ex_vat' => 100000,
            'amount_invoiced' => 100000,
        ]);

        $lines = $calc->linesForPayment($deal, 100000, 0);
        $byRole = collect($lines)->keyBy('role');

        $this->assertSame(7260.0, $byRole['closer']['commission_amount']);
        $this->assertSame(4840.0, $byRole['originator']['commission_amount']);
        $this->assertSame(7, $byRole['closer']['beneficiary_user_id']);
        $this->assertSame(3, $byRole['originator']['beneficiary_user_id']);
    }

    public function test_month_thirteen_pays_only_the_increase_at_the_band_already_reached(): void
    {
        $calc = $this->calculator();
        $deal = $this->deal([
            'deal_type' => CommissionDeal::TYPE_RECURRING,
            'recurring_month' => 13,
            'strategic_rate' => 0.05,
            'gross_profit' => 530000,
            'revenue_ex_vat' => 530000,
            'amount_invoiced' => 530000,
            'rate_snapshot' => ['baseline_monthly_gp' => 40000],
        ]);

        $lines = $calc->linesForPayment($deal, 50000, 480000);

        $this->assertCount(1, $lines);
        $this->assertSame(10000.0, $lines[0]['gross_profit_slice']);
        $this->assertSame(500.0, $lines[0]['commission_amount']);
    }
}
