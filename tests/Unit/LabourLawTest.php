<?php

namespace Tests\Unit;

use App\Support\LabourLaw;
use Tests\TestCase;

class LabourLawTest extends TestCase
{
    /**
     * @param  array<string, mixed>  $over
     * @return array<string, mixed>
     */
    protected function law(array $over = []): array
    {
        return LabourLaw::assess(array_merge([
            'effective_date' => '2027-01-01',
            'end_date' => '2027-12-31',
            'monthly_salary' => 8000,
            'hours_per_week' => 40,
            'annual_leave_days' => 15,
            'probation_months' => 3,
            'contract_type' => 'fixed_term',
            'job_title_slug' => 'business-developer',
            'job_title_name' => 'Business Developer',
            'fixed_term_reason' => null,
            'registered_learnership' => false,
            'headcount' => 4,
        ], $over));
    }

    public function test_floor_holds_and_a_sales_role_gets_a_limited_restraint(): void
    {
        $law = $this->law();

        $this->assertSame([], $law['blockers']);
        $this->assertFalse($law['above_threshold']);
        $this->assertFalse($law['section_198b']);
        $this->assertSame('customer', $law['role_family']);
        $this->assertTrue($law['restraint']);
        $this->assertTrue(LabourLaw::includeClause('overtime', $law));
        $this->assertFalse(LabourLaw::includeClause('working_time_above', $law));
        $this->assertTrue(LabourLaw::includeClause('non_solicitation', $law));
        $this->assertStringContainsString('fewer than 10', $law['fixed_term_law']);
        $this->assertStringContainsString('R30.23', $law['remuneration_floor']);
        $this->assertStringContainsString('54075', $law['floor'][1]);
    }

    public function test_pay_under_the_national_minimum_wage_blocks_approval(): void
    {
        $law = $this->law(['monthly_salary' => 1000]);

        $this->assertContains('pay at or above the national minimum wage (R30.23 per hour)', $law['blockers']);
    }

    public function test_a_missing_salary_is_named_once(): void
    {
        $law = $this->law(['monthly_salary' => null]);

        $this->assertSame(['salary'], array_values(array_filter(
            $law['blockers'],
            fn ($item) => $item === 'salary' || str_contains($item, 'national minimum wage')
        )));
    }

    public function test_pay_at_the_minimum_is_allowed_and_a_cent_below_is_not(): void
    {
        $hours = 40 * 52 / 12;
        $minimum = round($hours * 30.23, 2);

        $this->assertSame([], $this->law(['monthly_salary' => $minimum])['blockers']);
        $this->assertContains(
            'pay at or above the national minimum wage (R30.23 per hour)',
            $this->law(['monthly_salary' => $minimum - 0.01])['blockers']
        );
    }

    public function test_earnings_above_the_threshold_drop_overtime_and_keep_the_floor(): void
    {
        $law = $this->law(['monthly_salary' => 25000]);

        $this->assertTrue($law['above_threshold']);
        $this->assertFalse($law['section_198b']);
        $this->assertFalse(LabourLaw::includeClause('overtime', $law));
        $this->assertTrue(LabourLaw::includeClause('working_time_above', $law));
        $this->assertStringContainsString('54544', implode(' ', $law['floor']));
        $this->assertNotContains('salary', $law['blockers']);
    }

    public function test_section_198b_requires_a_listed_reason_only_when_it_applies(): void
    {
        $blocked = $this->law(['headcount' => 12]);
        $this->assertTrue($blocked['section_198b']);
        $this->assertContains('a section 198B reason', $blocked['blockers']);

        $project = $this->law(['headcount' => 12, 'fixed_term_reason' => 'project']);
        $this->assertSame([], $project['blockers']);
        $this->assertStringContainsString('section 198B(6)', $project['fixed_term_law']);
        $this->assertStringNotContainsString('198B(10)', $project['fixed_term_law']);

        $short = $this->law([
            'headcount' => 12,
            'end_date' => '2027-03-31',
        ]);
        $this->assertNotContains('a section 198B reason', $short['blockers']);
    }

    public function test_project_terms_longer_than_24_months_state_the_severance_rule(): void
    {
        $project = $this->law([
            'headcount' => 12,
            'fixed_term_reason' => 'project',
            'end_date' => '2029-01-31',
        ]);
        $training = $this->law([
            'headcount' => 12,
            'fixed_term_reason' => 'training',
            'end_date' => '2029-06-01',
        ]);

        $this->assertStringContainsString('198B(10)', $project['fixed_term_law']);
        $this->assertStringContainsString('198B(11)', $project['fixed_term_law']);
        $this->assertStringNotContainsString('198B(10)', $training['fixed_term_law']);
    }

    public function test_a_divided_business_loses_the_small_employer_exemption(): void
    {
        config(['labour_law.employer.divided_from_existing_business' => true]);
        try {
            $law = $this->law(['headcount' => 4]);

            $this->assertTrue($law['section_198b']);
            $this->assertTrue($law['exemption_disqualified']);
            $this->assertContains('a section 198B reason', $law['blockers']);
        } finally {
            config(['labour_law.employer.divided_from_existing_business' => false]);
        }
    }

    public function test_learners_and_general_roles_do_not_get_a_restraint(): void
    {
        $intern = $this->law([
            'contract_type' => 'internship',
            'job_title_slug' => 'software-dev-intern',
            'job_title_name' => 'Software Development Intern',
            'fixed_term_reason' => 'training',
        ]);
        $ops = $this->law([
            'job_title_slug' => 'operations-manager',
            'job_title_name' => 'Operations Manager',
        ]);
        $technical = $this->law([
            'job_title_slug' => 'iot-specialist',
            'job_title_name' => 'IoT Specialist',
        ]);

        $this->assertSame('learner', $intern['role_family']);
        $this->assertFalse($intern['restraint']);
        $this->assertFalse(LabourLaw::includeClause('non_solicitation', $intern));
        $this->assertSame('general', $ops['role_family']);
        $this->assertFalse($ops['restraint']);
        $this->assertSame('technical', $technical['role_family']);
        $this->assertTrue($technical['restraint']);
    }

    public function test_a_registered_learnership_uses_schedule_2_instead_of_the_hourly_wage(): void
    {
        $law = $this->law([
            'contract_type' => 'internship',
            'job_title_slug' => 'software-dev-intern',
            'job_title_name' => 'Software Development Intern',
            'monthly_salary' => 1000,
            'registered_learnership' => true,
            'fixed_term_reason' => 'training',
        ]);

        $this->assertNotContains('pay at or above the national minimum wage (R30.23 per hour)', $law['blockers']);
        $this->assertStringContainsString('Schedule 2', $law['remuneration_floor']);
    }

    public function test_probation_over_six_months_and_a_start_date_before_the_pinned_table_are_blocked(): void
    {
        $this->assertContains('probation of 6 months or less', $this->law(['probation_months' => 7])['blockers']);
        $this->assertContains('a start date on or after 1 March 2025', $this->law(['effective_date' => '2024-06-01'])['blockers']);
    }

    public function test_a_program_fee_is_not_treated_as_a_monthly_salary(): void
    {
        $law = $this->law([
            'pay_basis' => 'per_program',
            'monthly_salary' => 10000,
            'hours_per_week' => 20,
            'contract_type' => 'part_time',
            'fixed_term_reason' => 'project',
            'job_title_slug' => 'iot-specialist',
            'job_title_name' => 'IoT Specialist',
        ]);

        $this->assertSame([], $law['blockers']);
        $this->assertFalse($law['above_threshold']);
        $this->assertStringContainsString('program fee', $law['pay_terms']);
        $this->assertStringContainsString('not a monthly salary', $law['pay_terms']);
        $this->assertStringContainsString('R30.23', $law['remuneration_floor']);
        $this->assertStringNotContainsString('gross monthly basic salary', $law['pay_terms']);
        $this->assertStringContainsString('PAYE paid to SARS', $law['pay_terms']);
        $this->assertStringContainsString('R315.00', $law['pay_terms']);
        $this->assertStringContainsString('R100.00', $law['pay_terms']);
        $this->assertStringContainsString('R9,585.00', $law['pay_terms']);
    }

    public function test_paye_and_uif_on_the_salary(): void
    {
        $ten = LabourLaw::statutoryBreakdown(10000);
        $this->assertSame(315.00, $ten['paye']);
        $this->assertSame(100.00, $ten['uif_employee']);
        $this->assertSame(100.00, $ten['uif_employer']);
        $this->assertSame(100.00, $ten['sdl']);
        $this->assertSame(9585.00, $ten['net']);

        $four = LabourLaw::statutoryBreakdown(4000);
        $this->assertSame(0.00, $four['paye']);
        $this->assertSame(40.00, $four['uif_employee']);
        $this->assertSame(3960.00, $four['net']);

        $eight = LabourLaw::statutoryBreakdown(8000);
        $this->assertSame(0.00, $eight['paye']);
        $this->assertSame(80.00, $eight['uif_employee']);
        $this->assertSame(7920.00, $eight['net']);

        $aboveCeiling = LabourLaw::statutoryBreakdown(20000);
        $this->assertSame(177.12, $aboveCeiling['uif_employee']);
        $this->assertSame(2115.00, $aboveCeiling['paye']);

        $monthly = $this->law(['monthly_salary' => 4000, 'hours_per_week' => 30]);
        $this->assertStringContainsString('R0.00', $monthly['pay_terms']);
        $this->assertStringContainsString('R40.00', $monthly['pay_terms']);
        $this->assertStringContainsString('R3,960.00', $monthly['pay_terms']);
        $this->assertStringContainsString('not taken off the Employee', $monthly['pay_terms']);
    }

    public function test_permanent_employment_does_not_need_an_end_date_or_a_fixed_term_reason(): void
    {
        $law = $this->law([
            'contract_type' => 'permanent',
            'end_date' => null,
            'monthly_salary' => 25000,
        ]);

        $this->assertSame([], $law['blockers']);
        $this->assertFalse($law['section_198b']);
        $this->assertSame('', $law['fixed_term_law']);
    }
}
