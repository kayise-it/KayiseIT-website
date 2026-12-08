<?php

namespace App\Console\Commands;

use App\Services\Hr\OnboardingReminder;
use Illuminate\Console\Command;

class RemindOnboarding extends Command
{
    protected $signature = 'onboarding:remind';

    protected $description = 'Email accepted staff, once a day for two weeks, until their profile and documents are complete';

    public function handle(OnboardingReminder $reminders): int
    {
        $sent = $reminders->sendDue();
        $this->info('Sent '.$sent.' onboarding reminder'.($sent === 1 ? '' : 's').'.');

        return self::SUCCESS;
    }
}
