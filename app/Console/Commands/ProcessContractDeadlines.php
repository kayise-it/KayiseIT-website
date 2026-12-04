<?php

namespace App\Console\Commands;

use App\Services\Hr\ContractWorkflow;
use Illuminate\Console\Command;

class ProcessContractDeadlines extends Command
{
    protected $signature = 'contracts:process-deadlines';

    protected $description = 'Send reminders for unanswered contracts and mark lapsed ones (no reply in 72 hours) as not interested';

    public function handle(ContractWorkflow $workflow): int
    {
        $r = $workflow->processDeadlines();
        $this->info("Reminders sent: {$r['reminded']}. Lapsed (not interested): {$r['lapsed']}.");

        return self::SUCCESS;
    }
}
