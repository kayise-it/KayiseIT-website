<?php

namespace App\Console\Commands;

use App\Services\Social\Dispatcher;
use Illuminate\Console\Command;

class DispatchDueSocialPosts extends Command
{
    protected $signature = 'social:dispatch-due';

    protected $description = 'Publish queued social posts whose scheduled time has arrived';

    public function handle(): int
    {
        $processed = Dispatcher::dispatchDuePosts();
        if ($processed > 0) {
            $this->info("Dispatched $processed post(s).");
        }

        return self::SUCCESS;
    }
}
