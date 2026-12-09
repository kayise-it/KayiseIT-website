<?php

namespace App\Console\Commands;

use App\Services\Hr\OnboardingReminder;
use Illuminate\Console\Command;

class RemindOnboarding extends Command
{
    protected $signature = 'documents:remind';

    protected $description = 'Email each approved staff member once a day until every required document is uploaded';

    public function handle(OnboardingReminder $reminders): int
    {
        $sent = $reminders->sendDue();
        $this->info('Sent '.$sent.' document reminder'.($sent === 1 ? '' : 's').'.');

        return self::SUCCESS;
    }
}
