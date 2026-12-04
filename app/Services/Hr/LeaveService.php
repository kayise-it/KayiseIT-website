<?php

namespace App\Services\Hr;

use App\Mail\HrNotificationMail;
use App\Models\Employee;
use App\Models\EmployeeContract;
use App\Models\EmployeeLeave;
use App\Models\HrAuditLog;
use App\Models\User;
use App\Services\Documents\OfficialPdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class LeaveService
{
    public function __construct(protected HrMailer $mailer) {}

    /**
     * South African public holidays for a year, with the Sunday → Monday rule.
     *
     * @return array<string, string> Y-m-d => name
     */
    public static function publicHolidays(int $year): array
    {
        $fixed = [
            '01-01' => "New Year's Day", '03-21' => 'Human Rights Day', '04-27' => 'Freedom Day',
            '05-01' => "Workers' Day", '06-16' => 'Youth Day', '08-09' => "National Women's Day",
            '09-24' => 'Heritage Day', '12-16' => 'Day of Reconciliation', '12-25' => 'Christmas Day',
            '12-26' => 'Day of Goodwill',
        ];
        $days = [];
        foreach ($fixed as $md => $name) {
            $d = Carbon::parse($year.'-'.$md);
            $days[$d->toDateString()] = $name;
            if ($d->isSunday()) {
                $days[$d->copy()->addDay()->toDateString()] = $name.' (observed)';
            }
        }
        $easter = self::easterSunday($year);
        $days[$easter->copy()->subDays(2)->toDateString()] = 'Good Friday';
        $days[$easter->copy()->addDay()->toDateString()] = 'Family Day';

        return $days;
    }

    public static function easterSunday(int $year): Carbon
    {
        // Anonymous Gregorian algorithm.
        $a = $year % 19; $b = intdiv($year, 100); $c = $year % 100;
        $d = intdiv($b, 4); $e = $b % 4; $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3); $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4); $k = $c % 4; $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        return Carbon::create($year, $month, $day)->startOfDay();
    }

    /**
     * Working days (Mon–Fri, excluding public holidays) between two dates inclusive.
     */
    public function workingDays(Carbon $start, Carbon $end): int
    {
        if ($end->lt($start)) {
            return 0;
        }
        $holidays = [];
        for ($y = $start->year; $y <= $end->year; $y++) {
            $holidays += self::publicHolidays($y);
        }
        $count = 0;
        foreach (CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay()) as $day) {
            if (! $day->isWeekend() && ! isset($holidays[$day->toDateString()])) {
                $count++;
            }
        }

        return $count;
    }

    public function annualEntitlement(Employee $employee): int
    {
        $contract = $employee->contracts()->where('status', EmployeeContract::STATUS_ACCEPTED)->orderByDesc('effective_date')->first();

        return (int) ($contract->annual_leave_days ?? config('contracts.leave_types.annual.days', 15));
    }

    /**
     * Current cycle window for a leave type, measured from the service start date.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public function cycle(Employee $employee, string $type, ?Carbon $on = null): array
    {
        $on = ($on ?: now())->copy()->startOfDay();
        $months = (int) (config('contracts.leave_types.'.$type.'.cycle_months') ?: 12);
        $start = $employee->serviceStartDate();
        if ($start->gt($on)) {
            return [$start, $start->copy()->addMonths($months)->subDay()];
        }
        $cycles = intdiv($start->diffInMonths($on), $months);
        $from = $start->copy()->addMonths($cycles * $months);

        return [$from, $from->copy()->addMonths($months)->subDay()];
    }

    /**
     * @return array<string, array{label: string, entitlement: ?float, accrued: ?float, taken: float, pending: float, balance: ?float, cycle: string}>
     */
    public function balances(Employee $employee): array
    {
        $out = [];
        $serviceStart = $employee->serviceStartDate();
        $monthsService = $serviceStart->lte(now()) ? $serviceStart->diffInMonths(now()) : 0;

        foreach (config('contracts.leave_types') as $type => $cfg) {
            [$from, $to] = $this->cycle($employee, $type);
            $query = $employee->leaves()->getQuery()->where('leave_type', $type)
                ->whereBetween('start_date', [$from->toDateString(), $to->toDateString()]);
            $taken = (float) (clone $query)->where('status', 'approved')->sum('days');
            $pending = (float) (clone $query)->where('status', 'pending')->sum('days');

            $entitlement = $cfg['days'] === null ? null : (float) $cfg['days'];
            $accrued = $entitlement;

            if ($type === 'annual') {
                $entitlement = (float) $this->annualEntitlement($employee);
                $monthsInCycle = min(12, $from->diffInMonths(now()));
                $accrued = round(min($entitlement, $entitlement / 12 * $monthsInCycle), 2);
            } elseif ($type === 'sick' && $monthsService < 6) {
                // First six months: one day for every 26 days worked.
                $worked = $this->workingDays($serviceStart, now());
                $accrued = (float) intdiv($worked, 26);
            } elseif ($type === 'family_responsibility' && $monthsService < 4) {
                $accrued = 0.0;
            }

            $out[$type] = [
                'label' => $cfg['label'],
                'entitlement' => $entitlement,
                'accrued' => $accrued,
                'taken' => $taken,
                'pending' => $pending,
                'balance' => $accrued === null ? null : round($accrued - $taken, 2),
                'cycle' => $from->format('j M Y').' – '.$to->format('j M Y'),
            ];
        }

        return $out;
    }

    public function audit(EmployeeLeave $leave, string $event, string $description, $actor = null, array $meta = []): void
    {
        HrAuditLog::record($leave, (int) $leave->employee_id, $event, $description, $actor, $meta);
    }

    /**
     * Approves leave, issues a clearance reference and emails the clearance letter.
     */
    public function approve(EmployeeLeave $leave, User $user, ?string $note = null): array
    {
        if ($leave->status !== 'pending') {
            throw new \RuntimeException('Only pending leave can be approved.');
        }
        $leave->forceFill([
            'status' => 'approved',
            'clearance_reference' => EmployeeLeave::nextClearanceReference(),
            'decided_by' => $user->id,
            'decided_by_name' => $user->name ?? $user->email,
            'decided_at' => now(),
            'decision_note' => $note,
        ])->save();
        $this->audit($leave, 'approved', 'Leave approved by '.$leave->decided_by_name.'; clearance '.$leave->clearance_reference.' issued.', $user);

        return $this->sendClearance($leave, $user);
    }

    public function sendClearance(EmployeeLeave $leave, ?User $user = null): array
    {
        $leave->loadMissing('employee');
        $result = $this->mailer->toEmployee($leave->employee, new HrNotificationMail(
            'Leave clearance '.$leave->clearance_reference.' – '.$leave->typeLabel(),
            'leave_clearance',
            ['leave' => $leave, 'employee' => $leave->employee],
            $this->clearancePdf($leave),
            $leave->clearance_reference.'.pdf',
        ));
        $this->audit(
            $leave,
            $result['ok'] ? 'email_sent' : 'email_failed',
            $result['ok']
                ? 'Clearance letter emailed to '.$result['to'].($result['cc'] ? ' (copy to '.$result['cc'].')' : '').'.'
                : 'Clearance email failed: '.$result['error'],
            $user ?? 'system'
        );

        return $result;
    }

    public function decline(EmployeeLeave $leave, User $user, ?string $note = null): void
    {
        if ($leave->status !== 'pending') {
            throw new \RuntimeException('Only pending leave can be declined.');
        }
        $leave->forceFill([
            'status' => 'declined',
            'decided_by' => $user->id,
            'decided_by_name' => $user->name ?? $user->email,
            'decided_at' => now(),
            'decision_note' => $note,
        ])->save();
        $this->audit($leave, 'declined', 'Leave declined by '.$leave->decided_by_name.'.'.($note ? ' Note: '.$note : ''), $user);
    }

    public function cancel(EmployeeLeave $leave, User $user): void
    {
        if (! in_array($leave->status, ['pending', 'approved'], true)) {
            throw new \RuntimeException('This leave is already closed.');
        }
        $was = $leave->status;
        $leave->forceFill(['status' => 'cancelled'])->save();
        $this->audit($leave, 'cancelled', 'Leave cancelled by '.($user->name ?? $user->email).' (was '.$was.').', $user);
    }

    public function clearancePdf(EmployeeLeave $leave): string
    {
        $leave->loadMissing('employee');

        return OfficialPdf::make('admin.dashboard.hr.leave_clearance', [
            'leave' => $leave,
            'employee' => $leave->employee,
            'balances' => $this->balances($leave->employee),
        ])->output();
    }
}
