<?php

namespace App\Services\Hr;

use App\Helpers\StaffFolderHelper;
use App\Mail\HrNotificationMail;
use App\Models\Employee;
use Illuminate\Support\Collection;

class OnboardingReminder
{
    public const WINDOW_DAYS = 14;

    /**
     * Items the staff member still has to finish. Empty means onboarding is complete.
     *
     * @return list<string>
     */
    public function missingItems(Employee $employee): array
    {
        $missing = [];

        foreach ([
            'phone' => 'Phone',
            'address' => 'Address',
            'province' => 'Province',
            'ID_number' => 'ID number',
        ] as $column => $label) {
            if (blank($employee->{$column})) {
                $missing[] = $label;
            }
        }

        foreach (StaffFolderHelper::DOCUMENT_TYPES as $meta) {
            if (blank($employee->{$meta['column']})) {
                $missing[] = $meta['label'];
            }
        }

        return $missing;
    }

    public function windowOpen(Employee $employee): bool
    {
        if ($employee->approved_at === null) {
            return false;
        }

        return $employee->approved_at->greaterThan(now()->subDays(self::WINDOW_DAYS));
    }

    /**
     * Accepted staff still inside the two-week window, not already emailed today,
     * who still have something missing.
     */
    public function dueEmployees(): Collection
    {
        $startOfToday = now()->startOfDay();

        return Employee::query()
            ->whereNotNull('approved_at')
            ->where('approved_at', '>', now()->subDays(self::WINDOW_DAYS))
            ->where(function ($query) use ($startOfToday) {
                $query->whereNull('onboarding_reminded_at')
                    ->orWhere('onboarding_reminded_at', '<', $startOfToday);
            })
            ->orderBy('id')
            ->get()
            ->filter(fn (Employee $employee) => $this->missingItems($employee) !== [])
            ->values();
    }

    public function sendDue(): int
    {
        $sent = 0;
        $mailer = app(HrMailer::class);

        foreach ($this->dueEmployees() as $employee) {
            $items = $this->missingItems($employee);
            $result = $mailer->toEmployee($employee, new HrNotificationMail(
                'Finish your '.config('company.name').' profile',
                'onboarding_reminder',
                [
                    'employee' => $employee,
                    'items' => $items,
                    'deadline' => $employee->approved_at->copy()->addDays(self::WINDOW_DAYS)->timezone(config('app.timezone')),
                    'url' => route('dashboard.profile', ['tab' => 'documents']),
                ],
            ));

            if ($result['ok']) {
                $employee->forceFill(['onboarding_reminded_at' => now()])->save();
                $sent++;
            }
        }

        return $sent;
    }
}
