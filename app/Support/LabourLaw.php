<?php

namespace App\Support;

use App\Models\Employee;
use App\Models\EmployeeContract;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Decides which employment-law rules are fixed and which follow this employee.
 *
 * The floor (BCEA section 4, the national minimum wage, leave, notice, lawful
 * dismissal) cannot be reduced. Pay, hours, role and contract type choose the
 * clauses that sit above that floor. A term that would be void is reported as
 * a blocker so the contract cannot be emailed.
 */
class LabourLaw
{
    public static function profile(EmployeeContract $contract, bool $fresh = false): array
    {
        if (! $fresh && is_array($contract->law_snapshot) && $contract->law_snapshot !== []) {
            return $contract->law_snapshot;
        }

        $contract->loadMissing('jobTitle');
        $slug = $contract->jobTitle?->slug ?: Str::slug((string) $contract->job_title_name);

        return self::assess([
            'effective_date' => optional($contract->effective_date)->toDateString(),
            'end_date' => optional($contract->end_date)->toDateString(),
            'monthly_salary' => $contract->monthly_salary,
            'hours_per_week' => $contract->hours_per_week,
            'annual_leave_days' => $contract->annual_leave_days,
            'probation_months' => $contract->probation_months,
            'contract_type' => $contract->contract_type,
            'job_title_slug' => $slug,
            'job_title_name' => $contract->job_title_name,
            'fixed_term_reason' => $contract->fixed_term_reason,
            'registered_learnership' => (bool) $contract->registered_learnership,
            'pay_basis' => $contract->pay_basis ?: 'monthly',
            'headcount' => self::headcount(),
        ]);
    }

    public static function blockers(EmployeeContract $contract): array
    {
        return self::profile($contract, true)['blockers'];
    }

    public static function headcount(): int
    {
        $set = config('labour_law.employer.headcount');
        if ($set !== null && $set !== '') {
            return (int) $set;
        }

        return Employee::query()->count();
    }

    /**
     * @param  array<string, mixed>  $in
     * @return array<string, mixed>
     */
    public static function assess(array $in): array
    {
        $date = filled($in['effective_date'] ?? null)
            ? Carbon::parse($in['effective_date'])->startOfDay()
            : now()->startOfDay();

        $nmw = self::band(config('labour_law.nmw', []), $date);
        $threshold = self::band(config('labour_law.thresholds', []), $date);
        $hours = (float) ($in['hours_per_week'] ?? 0);
        $salary = $in['monthly_salary'];
        $salary = $salary === null || $salary === '' ? null : (float) $salary;
        $monthlyHours = $hours > 0 ? $hours * 52 / 12 : 0;
        $hourly = ($salary !== null && $monthlyHours > 0) ? $salary / $monthlyHours : null;
        $learnership = (bool) ($in['registered_learnership'] ?? false);
        $payBasis = ($in['pay_basis'] ?? 'monthly') === 'per_program' ? 'per_program' : 'monthly';
        $annual = ($salary !== null && $payBasis === 'monthly') ? round($salary * 12, 2) : null;
        $above = $threshold && $annual !== null && $annual > (float) $threshold['annual'];
        $type = (string) ($in['contract_type'] ?? 'fixed_term');
        $fixed = $type !== 'permanent';
        $headcount = (int) ($in['headcount'] ?? 0);
        $reasonKey = filled($in['fixed_term_reason'] ?? null) ? (string) $in['fixed_term_reason'] : null;
        $reasons = config('labour_law.fixed_term_reasons', []);
        if ($reasonKey !== null && ! array_key_exists($reasonKey, $reasons)) {
            $reasonKey = null;
        }

        $disqualified = self::exemptionDisqualified();
        $small = $headcount < 10 && ! $disqualified;
        $startup = self::startupExemption($headcount, $date);
        $section198b = $fixed && ! $above && ! $small && ! $startup;
        $longerThanThree = $fixed && self::longerThanMonths($in['effective_date'] ?? null, $in['end_date'] ?? null, 3);
        $longerThanTwentyFour = $fixed && self::longerThanMonths($in['effective_date'] ?? null, $in['end_date'] ?? null, 24);
        $needsReason = $section198b && $longerThanThree && $reasonKey === null;

        $family = self::roleFamily((string) ($in['job_title_slug'] ?? ''), (string) ($in['job_title_name'] ?? ''), $type);
        $restraint = in_array($family, ['customer', 'technical'], true);

        $blockers = [];
        if ($salary === null || $salary <= 0) {
            $blockers[] = $payBasis === 'per_program' ? 'a program fee' : 'salary';
        } elseif ($payBasis === 'monthly' && $nmw && ! $learnership && $hourly !== null && round($salary, 2) < round($monthlyHours * (float) $nmw['hourly'], 2)) {
            $blockers[] = 'pay at or above the national minimum wage (R'.number_format((float) $nmw['hourly'], 2).' per hour)';
        }
        if ($fixed && empty($in['end_date'])) {
            $blockers[] = 'end date';
        }
        if ((int) ($in['annual_leave_days'] ?? 0) < 15) {
            $blockers[] = 'at least 15 days of annual leave';
        }
        $probationMax = (int) config('labour_law.probation_months_max', 6);
        if ((int) ($in['probation_months'] ?? 0) > $probationMax) {
            $blockers[] = 'probation of '.$probationMax.' months or less';
        }
        if (! $nmw || ! $threshold) {
            $blockers[] = 'a start date on or after 1 March 2025';
        }
        if ($needsReason) {
            $blockers[] = 'a section 198B reason';
        }

        $profile = [
            'as_at' => $date->toDateString(),
            'annual_earnings' => $annual,
            'annual_earnings_label' => $annual === null ? 'not set' : self::rand($annual),
            'hourly_rate' => $hourly,
            'threshold_amount' => $threshold['annual'] ?? null,
            'threshold_label' => $threshold ? self::rand((float) $threshold['annual']) : '',
            'threshold_gazette' => $threshold['gazette'] ?? '',
            'threshold_effective' => $threshold['effective_label'] ?? '',
            'above_threshold' => $above,
            'nmw_hourly' => $nmw ? number_format((float) $nmw['hourly'], 2) : '',
            'nmw_gazette' => $nmw['gazette'] ?? '',
            'nmw_effective' => $nmw['effective_label'] ?? '',
            'registered_learnership' => $learnership,
            'headcount' => $headcount,
            'small_employer' => $small,
            'startup_exemption' => $startup,
            'exemption_disqualified' => $disqualified,
            'section_198b' => $section198b,
            'longer_than_24_months' => $longerThanTwentyFour,
            'fixed_term_reason' => $reasonKey,
            'fixed_term_reason_label' => $reasonKey ? $reasons[$reasonKey] : null,
            'needs_198b_reason' => $needsReason,
            'role_family' => $family,
            'restraint' => $restraint,
            'contract_type' => $type,
            'pay_basis' => $payBasis,
            'blockers' => $blockers,
        ];

        $profile['pay_terms'] = self::payTerms($profile, $in, $salary, $hours, $hourly);
        $profile['hours_note'] = $payBasis === 'per_program'
            ? 'The Employee is not employed full time. The Employee works when the Company assigns a program, and the dates and hours are agreed in writing before that program starts. The Employee is not required to be at work, and is not paid, in a week with no assigned program.'
            : '';
        $profile['floor'] = self::floorLines($profile);
        $profile['specs'] = self::specLines($profile, $fixed, $longerThanThree);
        $profile['fixed_term_law'] = self::fixedTermLaw($profile, $fixed, $longerThanThree);
        $profile['remuneration_floor'] = self::remunerationFloor($profile);

        return $profile;
    }

    public static function includeClause(?string $key, array $profile): bool
    {
        return match ($key) {
            'overtime' => ! ($profile['above_threshold'] ?? false),
            'working_time_above' => (bool) ($profile['above_threshold'] ?? false),
            'non_solicitation' => (bool) ($profile['restraint'] ?? false),
            default => true,
        };
    }

    /**
     * @param  list<array<string, mixed>>  $bands
     * @return array<string, mixed>|null
     */
    public static function band(array $bands, Carbon $date): ?array
    {
        $chosen = null;
        foreach ($bands as $band) {
            $effective = Carbon::parse($band['effective'])->startOfDay();
            if ($effective->gt($date)) {
                continue;
            }
            if ($chosen === null || $effective->gt(Carbon::parse($chosen['effective']))) {
                $chosen = $band;
            }
        }

        return $chosen;
    }

    public static function longerThanMonths(mixed $start, mixed $end, int $months): bool
    {
        if (! filled($start) || ! filled($end)) {
            return false;
        }

        $from = Carbon::parse($start)->startOfDay();
        $to = Carbon::parse($end)->startOfDay();

        return $to->gt($from->copy()->addMonths($months)->subDay());
    }

    public static function rand(float $amount): string
    {
        return 'R'.number_format($amount, 2);
    }

    protected static function startupExemption(int $headcount, Carbon $date): bool
    {
        $started = config('labour_law.employer.operations_started');
        if (! filled($started) || self::exemptionDisqualified()) {
            return false;
        }
        if ($headcount >= 50) {
            return false;
        }

        return Carbon::parse($started)->startOfDay()->gt($date->copy()->subYears(2));
    }

    protected static function exemptionDisqualified(): bool
    {
        return (bool) config('labour_law.employer.divided_from_existing_business')
            || (bool) config('labour_law.employer.conducts_more_than_one_business');
    }

    protected static function roleFamily(string $slug, string $name, string $type): string
    {
        $haystack = strtolower($slug.' '.$name);
        if ($type === 'internship' || str_contains($haystack, 'intern')) {
            return 'learner';
        }
        if (in_array($slug, config('labour_law.customer_slugs', []), true)) {
            return 'customer';
        }
        if (in_array($slug, config('labour_law.technical_slugs', []), true) || preg_match('/software|developer|engineer/', $haystack)) {
            return 'technical';
        }

        return 'general';
    }

    /**
     * @param  array<string, mixed>  $profile
     * @return list<string>
     */
    protected static function floorLines(array $profile): array
    {
        $wage = $profile['nmw_hourly'] !== ''
            ? 'R'.$profile['nmw_hourly'].' per ordinary hour from '.$profile['nmw_effective'].' ('.$profile['nmw_gazette'].').'
            : 'the pinned wage table does not cover this start date.';

        $threshold = $profile['threshold_label'] !== ''
            ? $profile['threshold_label'].' a year from '.$profile['threshold_effective'].' ('.$profile['threshold_gazette'].').'
            : 'the pinned threshold table does not cover this start date.';

        return [
            'BCEA section 4: a basic condition stands unless this contract is more favourable to the employee, or the Act itself allows the change.',
            'National minimum wage: '.$wage,
            'BCEA earnings threshold: '.$threshold.' Employees paid above it fall outside sections 9, 10, 11, 12, 14, 15, 16, 17(2) and 18(3). Leave, notice, deductions and severance stay.',
            'Annual leave of at least 21 consecutive days (BCEA section 20), sick leave, family responsibility leave and parental leave as the BCEA sets them.',
            'Notice is four weeks either way. That is longer than BCEA section 37(1) and equal for both parties, as section 37(3) requires.',
            'Deductions only as BCEA section 34 allows, and only up to 25% of net pay in a month.',
            'Dismissal only for a fair reason and after a fair procedure (section 188 of the LRA and the Code of Good Practice: Dismissal, General Notice 3470 of 2025). A small business may use a less formal procedure (item 3 of that Code). The employee must still be heard. Probation is not a way around that procedure.',
            'No unfair discrimination (Employment Equity Act section 6). A difference in this contract has to follow the role, the hours or the contract type.',
        ];
    }

    /**
     * @param  array<string, mixed>  $profile
     * @return list<string>
     */
    protected static function specLines(array $profile, bool $fixed, bool $longerThanThree): array
    {
        $lines = [];

        if ($profile['pay_basis'] === 'per_program') {
            $lines[] = 'Pay is a fee each time the Company runs a program this employee is assigned to, not a monthly salary and not full-time work. Nothing is paid in a week with no program. The fee is topped up if the hours actually worked would otherwise fall below the national minimum wage. Working-time protections in the BCEA stay in place.';
        } elseif ($profile['annual_earnings'] === null) {
            $lines[] = 'Salary is not set, so working-time clauses stay on the below-threshold wording until a salary is saved.';
        } elseif ($profile['above_threshold']) {
            $lines[] = 'Earnings are '.$profile['annual_earnings_label'].' a year, above the threshold of '.$profile['threshold_label'].'. Ordinary-hours and overtime pay in BCEA sections 9 and 10 do not apply. Further reasonable hours are unpaid. Leave, notice and deductions still apply.';
        } else {
            $lines[] = 'Earnings are '.$profile['annual_earnings_label'].' a year, at or below the threshold of '.$profile['threshold_label'].'. Overtime, meal intervals, rest periods and Sunday and public-holiday pay apply as the BCEA sets them.';
        }

        if ($profile['registered_learnership']) {
            $lines[] = 'This is marked as a registered learnership under section 17 of the Skills Development Act. The hourly national minimum wage is not the floor. Pay must be the Schedule 2 allowance for the employee\'s credit level. Approve this only when that learnership agreement is signed.';
        }

        $lines[] = match ($profile['role_family']) {
            'customer' => 'Role: customer connection. A six-month ban on soliciting people this employee actually dealt with is included. A ban on working in the industry is left out, because Basson v Chilwan 1993 (3) SA 742 (A) and Reddy v Siemens 2007 (2) SA 486 (SCA) treat that wider ban as unreasonable.',
            'technical' => 'Role: technical. Copyright in work created in the job vests in the Company (Copyright Act section 21(1)(d)), and source code stays confidential. The same six-month non-solicitation applies. The employee may still work as a developer elsewhere.',
            'learner' => 'Role: learner. Confidentiality and intellectual property apply. A restraint of trade is left out. A learner rarely has a customer connection a court will protect.',
            default => 'Role: no customer connection that will support a restraint. Confidentiality and intellectual property apply. A restraint of trade is left out.',
        };

        if (! $fixed) {
            $lines[] = 'Permanent employment. Section 198B of the LRA, which limits fixed terms, does not apply.';
        } elseif ($profile['above_threshold']) {
            $lines[] = 'Section 198B does not apply, because earnings are above the BCEA threshold (section 198B(2)(a)).';
        } elseif ($profile['small_employer']) {
            $lines[] = 'Section 198B does not apply, because the Company employs '.$profile['headcount'].' people, fewer than 10 (section 198B(2)(b)).';
        } elseif ($profile['startup_exemption']) {
            $lines[] = 'Section 198B does not apply, because the Company employs fewer than 50 people and has been in operation for less than two years (section 198B(2)(b)).';
        } else {
            if ($profile['exemption_disqualified']) {
                $lines[] = 'The fewer-than-10 and young-business exemptions do not apply, because the business conducts more than one business or was formed by dividing an existing business (section 198B(2)(b)).';
            }
            if (! $longerThanThree) {
                $lines[] = 'Section 198B applies, and the term is three months or shorter, so a listed justification is not required yet.';
            } elseif ($profile['fixed_term_reason_label']) {
                $lines[] = 'Section 198B applies. The term is longer than three months. The recorded justification is: '.$profile['fixed_term_reason_label'].'.';
            } else {
                $lines[] = 'Section 198B applies and the term is longer than three months. Choose a justification from section 198B(4). A wish to avoid permanent employment is not on that list, and section 198B(5) would deem the job indefinite.';
            }
        }

        if ($profile['section_198b'] && $profile['longer_than_24_months'] && $profile['fixed_term_reason'] === 'project') {
            $lines[] = 'This is a project contract longer than 24 months. On expiry the Company pays severance of one week per completed year, unless before then it offers or secures work on the same or similar terms (section 198B(10) and (11)). That severance rule is limited to a section 198B(4)(d) project.';
        }

        return $lines;
    }

    /**
     * @param  array<string, mixed>  $profile
     */
    protected static function fixedTermLaw(array $profile, bool $fixed, bool $longerThanThree): string
    {
        if (! $fixed) {
            return '';
        }

        if (! $profile['section_198b']) {
            $why = match (true) {
                $profile['above_threshold'] => 'the Employee earns '.$profile['annual_earnings_label'].' a year, which is above the earnings threshold of '.$profile['threshold_label'].' ('.$profile['threshold_gazette'].', in force from '.$profile['threshold_effective'].'). Section 198B(2)(a) of the LRA therefore excludes this Agreement',
                $profile['small_employer'] => 'the Company employs '.$profile['headcount'].' employees, which is fewer than 10. Section 198B(2)(b) of the LRA therefore excludes this Agreement',
                $profile['startup_exemption'] => 'the Company employs fewer than 50 employees and, at the Effective Date, has been in operation for less than two years. Section 198B(2)(b) of the LRA therefore excludes this Agreement',
                default => 'section 198B of the LRA does not apply to this Agreement',
            };

            return "Section 198B of the LRA does not apply, because {$why}.\n\nThe parties record that the appointment is for a defined period so that the Company can assess the operational need for the position. That commercial reason is not relied on as a section 198B(4) justification.";
        }

        $head = 'Section 198B of the LRA applies. The Company employs '.$profile['headcount'].' employees, and the Employee\'s earnings of '.$profile['annual_earnings_label'].' a year are not above the BCEA threshold of '.$profile['threshold_label'].' ('.$profile['threshold_gazette'].').';

        if (! $longerThanThree) {
            return $head."\n\nThe term is not longer than three months, so section 198B(3) does not yet require a listed justification. If the Company extends the term beyond three months, it will record a reason listed in section 198B(4) before the extension.";
        }

        if (! $profile['fixed_term_reason_label']) {
            return $head."\n\nThe term is longer than three months and no justification under section 198B(4) has been selected. This Agreement must not be issued until that reason is recorded. A reason that is not on that list does not justify the fixed term, and section 198B(5) would deem the employment indefinite.";
        }

        $text = $head."\n\nThe term is longer than three months. The justifiable reason for purposes of section 198B(3) and (4) is that ".$profile['fixed_term_reason_label'].". This clause is the written statement of that reason required by section 198B(6).\n\nIf that reason ceases to be true, the employment is deemed to be indefinite, as section 198B(5) provides. For as long as the term is longer than three months, the Employee is not treated less favourably than a permanent employee doing the same or similar work, as section 198B(8) requires, unless there is a justifiable reason for a difference.";

        if ($profile['longer_than_24_months'] && $profile['fixed_term_reason'] === 'project') {
            $text .= "\n\nThe Employee is employed to work exclusively on a specific project, and the term exceeds 24 months. If the contract runs to the End Date, the Company will pay severance pay equal to one week's remuneration for each completed year of the contract, calculated in accordance with section 35 of the BCEA. This is section 198B(10), which applies to a project under section 198B(4)(d) and not to every fixed term. Severance is not payable if, before the End Date, the Company offers the Employee employment, or secures employment with another employer, which starts on the End Date on the same or similar terms (section 198B(11)). The expiry row in the termination clause is read with this paragraph.";
        }

        return $text;
    }

    /**
     * @param  array<string, mixed>  $profile
     */
    protected static function remunerationFloor(array $profile): string
    {
        if (($profile['pay_basis'] ?? 'monthly') === 'per_program') {
            $wage = $profile['nmw_hourly'] === ''
                ? 'the national minimum wage in force on the Effective Date'
                : 'R'.$profile['nmw_hourly'].' per ordinary hour ('.$profile['nmw_gazette'].', in force from '.$profile['nmw_effective'].')';

            return 'The program fee is guaranteed for each program the Employee completes. For the hours actually worked on that program it will not be less than '.$wage.'. If the hours worked would put the fee below that wage, the Company pays the difference together with the fee.';
        }

        if ($profile['registered_learnership']) {
            return 'The basic salary is guaranteed. Because the Employee is employed under a learnership agreement contemplated in section 17 of the Skills Development Act 97 of 1998, the minimum payment is the allowance in Schedule 2 of the National Minimum Wage Act 9 of 2018 for the Employee\'s credit level and year of the learnership. The hourly rate in Schedule 1 of that Act does not apply. The amount in the table above is that allowance.';
        }

        if ($profile['nmw_hourly'] === '') {
            return 'The basic salary is guaranteed. It will not be less than the national minimum wage in force on the Effective Date.';
        }

        return 'The basic salary is guaranteed. It will not be less than the national minimum wage of R'.$profile['nmw_hourly'].' per ordinary hour ('.$profile['nmw_gazette'].', in force from '.$profile['nmw_effective'].'). If that wage rises above the Employee\'s hourly rate, the Company will increase the salary from the date of the increase.';
    }

    /**
     * @param  array<string, mixed>  $profile
     * @param  array<string, mixed>  $in
     */
    protected static function payTerms(array $profile, array $in, ?float $salary, float $hours, ?float $hourly): string
    {
        $start = filled($in['effective_date'] ?? null) ? Carbon::parse($in['effective_date'])->format('j F Y') : 'the Effective Date';
        $end = filled($in['end_date'] ?? null) ? Carbon::parse($in['end_date'])->format('j F Y') : 'not applicable';
        $money = $salary === null ? 'R0.00' : self::rand($salary);
        $hoursLabel = rtrim(rtrim(number_format($hours, 2), '0'), '.');
        $hourlyLabel = self::rand($hourly ?? 0);

        $breakdown = self::statutoryBreakdown($salary);

        if ($profile['pay_basis'] === 'per_program') {
            return "The Employee is paid {$money} for each program the Company assigns and the Employee completes. This is a program fee, not a monthly salary. It is paid by electronic transfer within seven days after the program ends.\n\n".self::salaryTable($breakdown, 'each time a program fee is paid')."\n\n".self::salaryNotes()."\n\nNo program fee is paid for a period in which the Company assigns no program.\n\nBefore each program the Company and the Employee agree in writing the dates, the hours and the work. Hours on a program do not exceed {$hoursLabel} hours a week unless the CEO agrees a higher number in writing for that program. A higher number is still paid at not less than the national minimum wage for the hours worked.";
        }

        return "The Company shall pay the Employee a gross salary of {$money} a month ({$hoursLabel} hours a week, {$hourlyLabel} an hour) from {$start} to {$end}. It is paid by electronic transfer into the Employee's nominated bank account on or before the 25th day of each month or, if that day is not a working day, on the preceding working day.\n\n".self::salaryTable($breakdown, 'each month')."\n\n".self::salaryNotes();
    }

    /**
     * PAYE, UIF and the skills development levy on a gross amount.
     * A person under 65, with no medical scheme fees tax credit and no retirement-fund deduction.
     *
     * @return array{gross: float, paye: float, uif_employee: float, uif_employer: float, sdl: float, net: float}|null
     */
    public static function statutoryBreakdown(?float $gross): ?array
    {
        if ($gross === null || $gross <= 0) {
            return null;
        }

        $paye = self::monthlyPaye($gross);
        $ceiling = (float) config('labour_law.uif.monthly_ceiling');
        $uifBase = min($gross, $ceiling);
        $uifEmployee = round($uifBase * (float) config('labour_law.uif.employee_rate'), 2);
        $uifEmployer = round($uifBase * (float) config('labour_law.uif.employer_rate'), 2);
        $sdl = round($gross * (float) config('labour_law.sdl.rate'), 2);

        return [
            'gross' => round($gross, 2),
            'paye' => $paye,
            'uif_employee' => $uifEmployee,
            'uif_employer' => $uifEmployer,
            'sdl' => $sdl,
            'net' => round($gross - $paye - $uifEmployee, 2),
        ];
    }

    public static function monthlyPaye(float $gross): float
    {
        $annual = round($gross * 12, 2);
        $tax = self::annualIncomeTax($annual);
        $rebate = (float) config('labour_law.paye.primary_rebate');
        $due = max(0, round($tax - $rebate, 2));

        return round($due / 12, 2);
    }

    public static function annualIncomeTax(float $annual): float
    {
        foreach (config('labour_law.paye.brackets') as $bracket) {
            if ($bracket['up_to'] === null || $annual <= (float) $bracket['up_to']) {
                return round((float) $bracket['base'] + ((float) $bracket['rate'] * ($annual - (float) $bracket['above'])), 2);
            }
        }

        return 0.0;
    }

    /**
     * @param  array{gross: float, paye: float, uif_employee: float, uif_employer: float, sdl: float, net: float}|null  $row
     */
    protected static function salaryTable(?array $row, string $when): string
    {
        if ($row === null) {
            return 'The statutory deductions are calculated when the gross amount is set.';
        }

        $line = fn (string $label, float $amount) => '| '.$label.' | '.self::rand($amount).' |';

        return "How that amount is split, {$when}:\n\n"
            ."| Item | Amount |\n"
            .$line('Gross amount', $row['gross'])."\n"
            .$line('PAYE paid to SARS', $row['paye'])."\n"
            .$line('UIF deducted from the Employee (1%)', $row['uif_employee'])."\n"
            .$line('Net paid to the Employee', $row['net'])."\n"
            .$line('UIF paid by the Company to SARS (1%, not deducted)', $row['uif_employer'])."\n"
            .$line('Skills development levy paid by the Company to SARS (1%, not deducted)', $row['sdl']);
    }

    protected static function salaryNotes(): string
    {
        $paye = config('labour_law.paye');
        $uif = config('labour_law.uif');
        $sdl = config('labour_law.sdl');

        return 'PAYE is employees\' tax under the Fourth Schedule to the Income Tax Act 58 of 1962. The figure above uses the SARS rates for '.$paye['year_label'].': 18% on taxable income up to R'.number_format($paye['brackets'][0]['up_to']).', less the primary rebate of '.self::rand((float) $paye['primary_rebate']).'. It is for a person under 65, with no medical scheme fees tax credit and no retirement-fund contribution. The rates for the year starting 1 March 2027 are not published yet. From that date the Company deducts the PAYE the new SARS rates require. The gross amount does not change because the rates change.'
            ."\n\nUIF is 1% from the Employee and 1% from the Company, under section 6 of the Unemployment Insurance Contributions Act 4 of 2002. Pay above ".self::rand((float) $uif['monthly_ceiling']).' a month is ignored, so neither side pays more than '.self::rand(round((float) $uif['monthly_ceiling'] * (float) $uif['employee_rate'], 2)).' on this amount. That ceiling has applied since 1 June 2021 ('.$uif['gazette'].'). The Company\'s 1% is not taken off the Employee\'s pay.'
            ."\n\nThe skills development levy is 1% under the Skills Development Levies Act 9 of 1999. The Company pays it to SARS. It is not deducted from the Employee. It is nil in a year when the Company's leviable amount is ".self::rand((float) $sdl['annual_exemption']).' or less.'
            ."\n\nCommission is paid on top of the gross amount. PAYE is deducted from commission in the month it is paid.";
    }
}
