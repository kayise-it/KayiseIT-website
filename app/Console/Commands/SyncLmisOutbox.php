<?php

namespace App\Console\Commands;

use App\Services\Lmis\LmisLearnerSyncService;
use App\Services\Lmis\LmisProgramSyncService;
use Illuminate\Console\Command;

class SyncLmisOutbox extends Command
{
    protected $signature = 'lmis:sync-outbox';

    protected $description = 'Flush pending LMIS outbox rows (learner transfers + legacy programme pushes)';

    public function handle(LmisProgramSyncService $programs, LmisLearnerSyncService $learners): int
    {
        $programCount = $programs->flushPending();
        $learnerCount = $learners->flushPending();
        $processed = $programCount + $learnerCount;

        $this->info("Processed {$processed} LMIS outbox row(s) ({$learnerCount} learner, {$programCount} program).");

        return Command::SUCCESS;
    }
}
