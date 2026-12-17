<?php

namespace App\Services\Hr;

use App\Mail\HrNotificationMail;
use App\Models\ContractDefault;
use App\Models\ContractSignatureSession;
use App\Models\EmployeeContract;
use App\Models\HrAuditLog;
use App\Models\User;
use App\Support\LabourLaw;
use App\Services\Documents\OfficialPdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContractWorkflow
{
    public function __construct(
        protected ContractBuilder $builder,
        protected HrMailer $mailer,
        protected ContractSignature $signatures,
    ) {}

    public function audit(EmployeeContract $c, string $event, string $description, $actor = null, array $meta = []): void
    {
        HrAuditLog::record($c, (int) $c->employee_id, $event, $description, $actor, $meta);
    }

    /**
     * Company approval: freezes the text, fingerprints it, opens the 72-hour window
     * and emails the review link to the staff member.
     */
    public function approveAndSend(EmployeeContract $c, User $approver): array
    {
        if (! in_array($c->status, [EmployeeContract::STATUS_DRAFT], true)) {
            throw new \RuntimeException('Only a draft can be approved and sent.');
        }
        $profile = LabourLaw::profile($c, true);
        if ($profile['blockers']) {
            throw new \RuntimeException('Add the '.implode(' and ', $profile['blockers']).' to '.$c->reference.' before approving it.');
        }
        $approverName = trim((string) ($approver->name ?: $approver->email));
        if ($approverName === '') {
            throw new \RuntimeException('A named person must approve '.$c->reference.' before it can be emailed.');
        }

        $token = Str::random(64);
        $hours = (int) config('contracts.response_window_hours', 72);

        $c->law_snapshot = $profile;
        $c->forceFill([
            'approved_by' => $approver->id,
            'approved_by_name' => $approverName,
            'approved_at' => now(),
        ]);
        $c->body_html = $this->builder->render($c);
        $c->content_hash = hash('sha256', $c->body_html);
        $c->forceFill([
            'status' => EmployeeContract::STATUS_SENT,
            'token_hash' => hash('sha256', $token),
            'sent_at' => now(),
            'expires_at' => now()->addHours($hours),
            'reminded_at' => null,
        ])->save();

        $this->audit($c, 'approved', 'Contract approved and issued by '.$c->approved_by_name.'.', $approver, [
            'content_hash' => $c->content_hash,
            'above_threshold' => $profile['above_threshold'],
            'section_198b' => $profile['section_198b'],
            'role_family' => $profile['role_family'],
            'nmw_gazette' => $profile['nmw_gazette'],
            'threshold_gazette' => $profile['threshold_gazette'],
        ]);

        $result = $this->mailer->toEmployee($c->employee, new HrNotificationMail(
            'Your '.config('company.name').' employment contract – please respond within '.$hours.' hours',
            'contract_offer',
            ['contract' => $c, 'employee' => $c->employee, 'url' => route('contracts.review', $token), 'hours' => $hours],
        ));
        $c->forceFill(['sent_to' => $result['to']])->save();
        $this->auditMail($c, 'offer', $result, $approver);

        return $result + ['url' => route('contracts.review', $token)];
    }

    /**
     * Draft contract for a newly added employee, using the job title's schedule
     * and standard terms. Salary is left blank so it must be set before approval.
     */
    public function createDefaultDraft(\App\Models\Employee $employee, ?User $by = null, string $source = 'new employee'): EmployeeContract
    {
        $employee->loadMissing('assignedTitle', 'manager');
        $titleName = $employee->assignedTitle?->name ?: ($employee->job_title ?: 'Staff member');
        $isIntern = str_contains(strtolower($titleName), 'intern');
        $start = now()->addMonthNoOverflow()->startOfMonth();
        $manager = $employee->manager;

        $shared = ContractDefault::current();
        $contract = $employee->contracts()->create([
            'job_title_id' => $employee->job_title_id,
            'job_title_name' => $titleName,
            'reference' => EmployeeContract::nextReference(),
            'contract_type' => $isIntern ? 'internship' : 'fixed_term',
            'fixed_term_reason' => $isIntern ? 'training' : null,
            'registered_learnership' => false,
            'pay_basis' => 'monthly',
            'effective_date' => $start,
            'end_date' => $start->copy()->addMonths(12)->subDay(),
            'probation_months' => $isIntern ? 1 : (int) $shared->probation_months,
            'monthly_salary' => null,
            'hours_per_week' => $shared->hours_per_week,
            'work_hours' => $shared->work_hours,
            'work_location' => $shared->work_location,
            'reports_to' => $manager ? 'the '.($manager->job_title ?: 'line manager').' ('.$manager->full_name.')' : 'the CEO',
            'annual_leave_days' => (int) $shared->annual_leave_days,
            'status' => EmployeeContract::STATUS_DRAFT,
            'created_by' => $by?->id,
        ]);
        $this->audit($contract, 'created', 'Draft '.$contract->reference.' generated automatically ('.$source.').', $by ?? 'system');

        return $contract;
    }

    /**
     * Write the shared hours, place of work and leave onto every draft.
     * Pay day is read when a draft is previewed or sent. Issued contracts stay as they were.
     */
    public function applyCommonTerms(ContractDefault $defaults, ?User $actor): int
    {
        $next = [
            'hours_per_week' => number_format((float) $defaults->hours_per_week, 1, '.', ''),
            'work_hours' => trim((string) $defaults->work_hours),
            'work_location' => trim((string) $defaults->work_location),
            'annual_leave_days' => (int) $defaults->annual_leave_days,
        ];

        $updated = 0;
        EmployeeContract::query()
            ->where('status', EmployeeContract::STATUS_DRAFT)
            ->whereNull('archived_at')
            ->orderBy('id')
            ->each(function (EmployeeContract $contract) use ($next, $actor, &$updated) {
                $current = [
                    'hours_per_week' => number_format((float) $contract->hours_per_week, 1, '.', ''),
                    'work_hours' => trim((string) $contract->work_hours),
                    'work_location' => trim((string) $contract->work_location),
                    'annual_leave_days' => (int) $contract->annual_leave_days,
                ];
                $hadSnapshot = is_array($contract->law_snapshot) && $contract->law_snapshot !== [];
                if ($current === $next && ! $hadSnapshot) {
                    return;
                }

                $changed = array_keys(array_filter(
                    $next,
                    fn ($value, $key) => (string) $current[$key] !== (string) $value,
                    ARRAY_FILTER_USE_BOTH
                ));
                $contract->law_snapshot = null;
                $contract->fill($next)->save();
                $detail = $changed === []
                    ? 'Pay day will be read from the staff contract settings.'
                    : 'Common terms updated from staff contract settings ('.implode(', ', $changed).').';
                $this->audit($contract, 'updated', $detail, $actor);
                $updated++;
            });

        return $updated;
    }

    public function findByToken(string $token): ?EmployeeContract
    {
        return EmployeeContract::with('employee')->where('token_hash', hash('sha256', $token))->first();
    }

    public function markViewed(EmployeeContract $c): void
    {
        if ($c->status !== EmployeeContract::STATUS_SENT) {
            return;
        }
        $first = ! $c->viewed_at;
        if ($first) {
            $c->forceFill(['viewed_at' => now()])->save();
        }
        $this->audit($c, 'viewed', $first ? 'Employee opened the contract for the first time.' : 'Employee opened the contract again.', 'employee');
    }

    public function accept(EmployeeContract $c, string $signedName, string $ip, ?string $userAgent, string $signToken): array
    {
        $this->assertOpen($c);
        $path = $this->signatures->take($c, $signToken);

        $c->forceFill([
            'status' => EmployeeContract::STATUS_ACCEPTED,
            'responded_at' => now(),
            'signed_name' => $signedName,
            'signed_ip' => $ip,
            'signed_user_agent' => mb_substr((string) $userAgent, 0, 500),
            'signature_path' => $path,
        ]);
        // Only the employee signature block changes; content_hash stays the
        // fingerprint of the text the employee was shown and accepted.
        $c->body_html = $this->builder->withEmployeeSignature($c->body_html ?: $this->builder->render($c), $c);
        $c->token_hash = null;
        $c->save();

        $this->audit($c, 'accepted', 'Employee digitally accepted the contract as "'.$signedName.'" with a handwritten signature.', 'employee', [
            'issued_hash' => $c->content_hash,
            'signed_copy_hash' => hash('sha256', $c->body_html),
            'signature' => true,
        ]);

        // Previous accepted contracts for this employee are superseded.
        EmployeeContract::where('employee_id', $c->employee_id)
            ->where('id', '!=', $c->id)
            ->whereIn('status', [EmployeeContract::STATUS_SENT, EmployeeContract::STATUS_DRAFT])
            ->get()
            ->each(function (EmployeeContract $other) use ($c) {
                $this->signatures->discardPending($other);
                $other->forceFill(['status' => EmployeeContract::STATUS_CANCELLED, 'token_hash' => null])->save();
                $this->audit($other, 'cancelled', 'Cancelled automatically: '.$c->reference.' was accepted.');
            });

        $result = $this->mailer->toEmployee($c->employee, new HrNotificationMail(
            'Confirmation: you accepted employment contract '.$c->reference,
            'contract_accepted',
            ['contract' => $c, 'employee' => $c->employee],
            $this->pdf($c),
            $c->reference.'.pdf',
        ));
        $this->auditMail($c, 'acceptance confirmation', $result);

        return $result;
    }

    public function decline(EmployeeContract $c, ?string $reason): array
    {
        $this->assertOpen($c);

        $this->signatures->discardPending($c);
        $c->forceFill([
            'status' => EmployeeContract::STATUS_DECLINED,
            'responded_at' => now(),
            'decline_reason' => $reason,
            'token_hash' => null,
        ])->save();
        $this->audit($c, 'declined', 'Employee declined the contract.'.($reason ? ' Reason: '.$reason : ''), 'employee');

        $result = $this->mailer->toEmployee($c->employee, new HrNotificationMail(
            'Confirmation: you declined employment contract '.$c->reference,
            'contract_declined',
            ['contract' => $c, 'employee' => $c->employee],
        ));
        $this->auditMail($c, 'decline confirmation', $result);

        return $result;
    }

    public function cancel(EmployeeContract $c, User $user): void
    {
        if (! in_array($c->status, [EmployeeContract::STATUS_DRAFT, EmployeeContract::STATUS_SENT], true)) {
            throw new \RuntimeException('Only a draft or an unanswered contract can be cancelled.');
        }
        $this->signatures->discardPending($c);
        $c->forceFill(['status' => EmployeeContract::STATUS_CANCELLED, 'token_hash' => null])->save();
        $this->audit($c, 'cancelled', 'Contract cancelled by '.($user->name ?? $user->email).'.', $user);
    }

    /**
     * Take a contract off the active file without destroying it.
     * The row, the signed text, and the signature stay until the retention date.
     */
    public function archive(EmployeeContract $c, User $user, string $reason): void
    {
        if ($c->isArchived()) {
            throw new \RuntimeException('This contract is already archived.');
        }

        $reason = trim($reason);
        if ($reason === '') {
            throw new \RuntimeException('Say why this contract is being archived.');
        }

        $this->signatures->discardPending($c);
        $c->forceFill([
            'archived_at' => now(),
            'archive_reason' => mb_substr($reason, 0, 500),
            'token_hash' => null,
        ])->save();

        $until = $c->archiveUntil()->timezone(config('app.timezone'))->format('j M Y');
        $this->audit($c, 'archived', 'Archived by '.($user->name ?? $user->email).'. Kept until '.$until.'. Reason: '.$c->archive_reason, $user);
    }

    /**
     * Remove archived contracts whose retention period has ended, including signature files.
     */
    public function purgeExpiredArchives(): int
    {
        $years = (int) config('contracts.archive_years', 5);
        $removed = 0;

        EmployeeContract::query()
            ->whereNotNull('archived_at')
            ->where('archived_at', '<=', now()->subYears($years))
            ->orderBy('id')
            ->each(function (EmployeeContract $contract) use (&$removed) {
                $this->purgeArchived($contract);
                $removed++;
            });

        return $removed;
    }

    protected function purgeArchived(EmployeeContract $contract): void
    {
        ContractSignatureSession::query()
            ->where('employee_contract_id', $contract->id)
            ->get()
            ->each(function (ContractSignatureSession $session) {
                if ($session->image_path) {
                    Storage::disk('local')->delete($session->image_path);
                }
            });

        if ($contract->signature_path) {
            Storage::disk('local')->delete($contract->signature_path);
        }

        $contract->auditLogs()->delete();
        $contract->delete();
    }

    /**
     * Runs from the scheduler: reminders inside the last window, then lapse.
     *
     * @return array{reminded: int, lapsed: int}
     */
    public function processDeadlines(): array
    {
        $reminded = 0;
        $lapsed = 0;
        $reminderHours = (int) config('contracts.reminder_hours_before_expiry', 24);

        EmployeeContract::with('employee')
            ->where('status', EmployeeContract::STATUS_SENT)
            ->where('expires_at', '<=', now())
            ->get()
            ->each(function (EmployeeContract $c) use (&$lapsed) {
                $this->lapse($c);
                $lapsed++;
            });

        EmployeeContract::with('employee')
            ->where('status', EmployeeContract::STATUS_SENT)
            ->whereNull('reminded_at')
            ->where('expires_at', '>', now())
            ->where('expires_at', '<=', now()->addHours($reminderHours))
            ->get()
            ->each(function (EmployeeContract $c) use (&$reminded) {
                $this->remind($c);
                $reminded++;
            });

        return compact('reminded', 'lapsed');
    }

    public function remind(EmployeeContract $c): void
    {
        // A fresh token is needed because only its hash is stored.
        $token = Str::random(64);
        $c->forceFill(['token_hash' => hash('sha256', $token), 'reminded_at' => now()])->save();

        $result = $this->mailer->toEmployee($c->employee, new HrNotificationMail(
            'Reminder: your '.config('company.name').' contract offer closes '.$c->expires_at->timezone(config('app.timezone'))->format('j M \a\t H:i'),
            'contract_reminder',
            ['contract' => $c, 'employee' => $c->employee, 'url' => route('contracts.review', $token)],
        ));
        $this->audit($c, 'reminder', 'Reminder sent; the offer closes '.$c->expires_at->timezone(config('app.timezone'))->format('j M Y H:i').'.');
        $this->auditMail($c, 'reminder', $result);
    }

    public function lapse(EmployeeContract $c): void
    {
        $hours = (int) config('contracts.response_window_hours', 72);
        $this->signatures->discardPending($c);
        $c->forceFill(['status' => EmployeeContract::STATUS_NOT_INTERESTED, 'token_hash' => null])->save();
        $this->audit($c, 'lapsed', 'No response within '.$hours.' hours; employee recorded as not interested.');

        $result = $this->mailer->toEmployee($c->employee, new HrNotificationMail(
            'Your '.config('company.name').' contract offer '.$c->reference.' has lapsed',
            'contract_lapsed',
            ['contract' => $c, 'employee' => $c->employee, 'hours' => $hours],
        ));
        $this->auditMail($c, 'lapse notice', $result);
    }

    public function pdf(EmployeeContract $c): string
    {
        $html = $c->body_html ?: $this->builder->render($c);

        return OfficialPdf::make('admin.dashboard.hr.contract_pdf', ['contract' => $c, 'html' => $html])->output();
    }

    protected function assertOpen(EmployeeContract $c): void
    {
        if ($c->isArchived() || $c->status !== EmployeeContract::STATUS_SENT) {
            throw new \RuntimeException('This contract is no longer open for a response.');
        }
        if ($c->expires_at && $c->expires_at->isPast()) {
            $this->lapse($c);
            throw new \RuntimeException('The response period for this contract has ended.');
        }
    }

    protected function auditMail(EmployeeContract $c, string $what, array $result, $actor = null): void
    {
        if ($result['ok']) {
            $this->audit($c, 'email_sent', ucfirst($what).' email sent to '.$result['to'].($result['cc'] ? ' (copy to '.$result['cc'].')' : '').'.', $actor ?? 'system');
        } else {
            $this->audit($c, 'email_failed', ucfirst($what).' email failed'.($result['to'] ? ' to '.$result['to'] : '').': '.$result['error'], $actor ?? 'system');
        }
    }
}
