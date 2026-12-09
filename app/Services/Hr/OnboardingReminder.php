<?php

namespace App\Services\Hr;

use App\Helpers\StaffEmailHelper;
use App\Helpers\StaffFolderHelper;
use App\Mail\HrNotificationMail;
use App\Models\Employee;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OnboardingReminder
{
    /**
     * Required staff documents that are not on file yet.
     *
     * @return list<string>
     */
    public function missingDocuments(Employee $employee): array
    {
        $missing = [];

        foreach (StaffFolderHelper::DOCUMENT_TYPES as $meta) {
            if (blank($employee->{$meta['column']})) {
                $missing[] = $meta['label'];
            }
        }

        return $missing;
    }

    /**
     * Approved staff who still owe documents and have not been emailed today.
     */
    public function dueEmployees(): Collection
    {
        $startOfToday = now()->startOfDay();

        return Employee::query()
            ->whereNotNull('approved_at')
            ->where(function ($query) use ($startOfToday) {
                $query->whereNull('onboarding_reminded_at')
                    ->orWhere('onboarding_reminded_at', '<', $startOfToday);
            })
            ->orderBy('id')
            ->get()
            ->filter(fn (Employee $employee) => $this->missingDocuments($employee) !== [])
            ->values();
    }

    public function sendDue(): int
    {
        $sent = 0;

        foreach ($this->dueEmployees() as $employee) {
            $items = $this->missingDocuments($employee);

            try {
                $to = StaffEmailHelper::mailbox($employee);
            } catch (\Throwable $e) {
                Log::warning('Document reminder skipped: '.$e->getMessage(), ['employee_id' => $employee->id]);
                continue;
            }

            try {
                Mail::mailer(StaffEmailHelper::outboundMailer())->to($to)->send(new HrNotificationMail(
                    'Upload your '.config('company.name', 'KAYISE IT').' documents',
                    'onboarding_reminder',
                    [
                        'employee' => $employee,
                        'items' => $items,
                        'url' => route('dashboard.profile', ['tab' => 'documents']),
                    ],
                ));
            } catch (\Throwable $e) {
                Log::error('Document reminder failed: '.$e->getMessage(), ['employee_id' => $employee->id]);
                continue;
            }

            $employee->forceFill(['onboarding_reminded_at' => now()])->save();
            $sent++;
        }

        return $sent;
    }
}
