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
     * Sends to the staff member's private email, with the work email copied so the
     * message still lands if the host blocks external delivery. Falls back to the
     * work email alone when there is no private address.
     *
     * @return array{ok: bool, to: ?string, cc: ?string, error: ?string}
     */
    public function toEmployee(Employee $employee, HrNotificationMail $mail): array
    {
        $personal = strtolower(trim((string) $employee->personal_email));
        $work = strtolower(trim((string) $employee->email));
        $personal = filter_var($personal, FILTER_VALIDATE_EMAIL) ? $personal : null;
        $work = filter_var($work, FILTER_VALIDATE_EMAIL) ? $work : null;

        $to = $personal ?: $work;
        $cc = $personal && $work && $personal !== $work ? $work : null;

        if (! $to) {
            return ['ok' => false, 'to' => null, 'cc' => null, 'error' => 'No private or work email on file.'];
        }

        try {
            $pending = Mail::mailer(StaffEmailHelper::outboundMailer())->to($to);
            if ($cc) {
                $pending->cc($cc);
            }
            $notify = config('contracts.notify_email');
            if ($notify && ! in_array(strtolower($notify), [$to, $cc], true)) {
                $pending->bcc($notify);
            }
            $pending->send($mail);

            return ['ok' => true, 'to' => $to, 'cc' => $cc, 'error' => null];
        } catch (\Throwable $e) {
            Log::error('HR email failed: '.$e->getMessage(), ['employee_id' => $employee->id, 'template' => $mail->template]);

            return ['ok' => false, 'to' => $to, 'cc' => $cc, 'error' => $e->getMessage()];
        }
    }
}
