<?php

namespace App\Services\Hr;

use App\Helpers\StaffEmailHelper;
use App\Mail\HrNotificationMail;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class HrMailer
{
    /**
     * Private email while setup is unfinished. The Kayise IT address after the
     * account is claimed and the required documents are on file.
     *
     * @return array{ok: bool, to: ?string, cc: ?string, error: ?string}
     */
    public function toEmployee(Employee $employee, HrNotificationMail $mail): array
    {
        try {
            $to = StaffEmailHelper::mailbox($employee);
        } catch (\Throwable $e) {
            return ['ok' => false, 'to' => null, 'cc' => null, 'error' => $e->getMessage()];
        }

        try {
            $pending = Mail::mailer(StaffEmailHelper::outboundMailer())->to($to);
            $notify = config('contracts.notify_email');
            if ($notify && strtolower((string) $notify) !== $to) {
                $pending->bcc($notify);
            }
            $pending->send($mail);

            return ['ok' => true, 'to' => $to, 'cc' => null, 'error' => null];
        } catch (\Throwable $e) {
            Log::error('HR email failed: '.$e->getMessage(), ['employee_id' => $employee->id, 'template' => $mail->template]);

            return ['ok' => false, 'to' => $to, 'cc' => null, 'error' => $e->getMessage()];
        }
    }
}
