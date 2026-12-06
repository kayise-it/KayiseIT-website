<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Services\StaffAccountProvisioner;
use Illuminate\Console\Command;

class ProvisionStaffAccounts extends Command
{
    protected $signature = 'staff:provision-accounts';

    protected $description = 'Create a claimable login for every employee';

    public function handle(StaffAccountProvisioner $provisioner): int
    {
        $result = $provisioner->provisionAll();

        $this->info('Created '.$result['created'].' login'.($result['created'] === 1 ? '' : 's').'.');
        $this->info('Linked '.$result['linked'].' existing login'.($result['linked'] === 1 ? '' : 's').'.');

        $claimable = Employee::query()->with('user')->orderBy('first_name')->get()
            ->filter(fn (Employee $employee) => $employee->user && $employee->user->mustCreatePassword());

        if ($claimable->isEmpty()) {
            $this->info('Every employee login already has a password.');

            return self::SUCCESS;
        }

        $this->newLine();
        $this->info('These work emails can sign in with a blank password and then choose one:');
        foreach ($claimable as $employee) {
            $this->line($employee->email);
        }

        return self::SUCCESS;
    }
}
