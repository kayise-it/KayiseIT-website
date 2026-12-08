<?php

namespace App\Console\Commands;

use App\Services\Hr\ContractWorkflow;
use Illuminate\Console\Command;

class PurgeArchivedContracts extends Command
{
    protected $signature = 'contracts:purge-archives';

    protected $description = 'Remove archived contracts whose five-year retention has ended';

    public function handle(ContractWorkflow $workflow): int
    {
        $removed = $workflow->purgeExpiredArchives();
        $this->info('Removed '.$removed.' archived contract'.($removed === 1 ? '' : 's').'.');

        return self::SUCCESS;
    }
}
