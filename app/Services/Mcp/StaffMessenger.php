<?php

namespace App\Services\Mcp;

use App\Helpers\StaffEmailHelper;
use App\Mail\HrNotificationMail;
use App\Mail\StaffAccountActivation;
use App\Mcp\Actor;
use App\Mcp\ToolException;
use App\Models\Employee;
use App\Services\Hr\OnboardingReminder;
use App\Services\StaffAccountProvisioner;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class StaffMessenger
{
    public function __construct(
        private StaffAccountProvisioner $accounts,
        private OnboardingReminder $onboarding,
    ) {
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function send(Actor $actor, array $args): array
    {
        if (! $actor->allows('staff:write')) {
            throw new ToolException('Forbidden.');
        }

        $template = (string) ($args['template'] ?? '');
        if (! in_array($template, ['activation', 'onboarding'], true)) {
            throw new ToolException('template must be activation or onboarding.');
        }

        $employee = Employee::query()->with('user')->find((int) ($args['id'] ?? 0));
        if (! $employee) {
            throw new ToolException('Staff member not found.');
        }
        if ($employee->user?->isSuperAdmin()) {
            throw new ToolException('The superadmin account is not emailed from this tool.');
        }

        $to = StaffEmailHelper::deliveryAddress($employee, 'work');
        if (empty($args['confirmed'])) {
            return [
                'confirmed' => false,
                'wrote' => false,
                'action' => 'staff_email',
                'definition' => 'Nothing was sent. The message goes to the work email only. Call again with confirmed=true.',
                'fields' => [
                    'id' => $employee->id,
                    'template' => $template,
                    'to' => $to,
                ],
            ];
        }

        if ($template === 'activation') {
            $this->sendActivation($employee, $to);
        } else {
            $this->sendOnboarding($employee, $to);
        }

        return [
            'wrote' => true,
            'template' => $template,
            'to' => $to,
        ];
    }

    private function sendActivation(Employee $employee, string $to): void
    {
        StaffEmailHelper::assignWorkEmail($employee);
        $employee->refresh();
        $user = $this->accounts->provision($employee);
        $token = Password::broker()->createToken($user);
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ], false));

        Mail::mailer($this->mailer())->to($to)->send(new StaffAccountActivation($employee, $user, $resetUrl, $to));
    }

    private function sendOnboarding(Employee $employee, string $to): void
    {
        $items = $this->onboarding->missingDocuments($employee);
        Mail::mailer($this->mailer())->to($to)->send(new HrNotificationMail(
            'Upload your '.config('company.name', 'KAYISE IT').' documents',
            'onboarding_reminder',
            [
                'employee' => $employee,
                'items' => $items,
                'url' => route('dashboard.profile', ['tab' => 'documents']),
            ],
        ));
        $employee->forceFill(['onboarding_reminded_at' => now()])->save();
    }

    private function mailer(): string
    {
        $default = (string) config('mail.default', 'sendmail');
        if (in_array($default, ['array', 'log'], true)) {
            return $default;
        }

        return StaffEmailHelper::outboundMailer();
    }
}
