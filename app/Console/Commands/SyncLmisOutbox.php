<?php

namespace App\Console\Commands;

use App\Services\Lmis\LmisProgramSyncService;
use Illuminate\Console\Command;

class SyncLmisOutbox extends Command
{
    protected $signature = 'lmis:sync-outbox';

    protected $description = 'Flush pending LMIS outbox rows (legacy programme pushes; Website is no longer write SoT)';

    public function handle(LmisProgramSyncService $sync): int
    {
        $processed = $sync->flushPending();

        $this->info("Processed {$processed} LMIS outbox row(s).");

        return Command::SUCCESS;
    }
}
