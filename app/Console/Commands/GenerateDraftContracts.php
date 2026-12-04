<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Services\Hr\ContractWorkflow;
use Illuminate\Console\Command;

class GenerateDraftContracts extends Command
{
    protected $signature = 'contracts:generate-drafts {--dry-run : List who would get a draft without creating anything}';

    protected $description = 'Create a draft contract for every staff member who has no contract yet';

    public function handle(ContractWorkflow $workflow): int
    {
        $employees = Employee::whereDoesntHave('contracts')->orderBy('first_name')->get();
        if ($employees->isEmpty()) {
            $this->info('Every staff member already has a contract.');

            return self::SUCCESS;
        }

        foreach ($employees as $employee) {
            if ($this->option('dry-run')) {
                $this->line('Would create: '.$employee->full_name.' ('.($employee->job_title ?: 'no title').')');
                continue;
            }
            $c = $workflow->createDefaultDraft($employee, null, 'bulk generation for existing staff');
            $this->line($c->reference.'  '.$employee->full_name.'  '.$c->job_title_name);
        }

        return self::SUCCESS;
    }
}
