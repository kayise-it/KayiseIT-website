<?php

namespace App\Console\Commands;

use App\Support\UiUxGuide;
use Illuminate\Console\Command;

class SyncUiUxGuide extends Command
{
    protected $signature = 'kayise:sync-ui-guide';

    protected $description = 'Rewrite the living UI/UX guidebook block from the component catalog';

    public function handle(): int
    {
        $changed = UiUxGuide::syncIfStale();
        $pending = UiUxGuide::pending();

        if ($changed === []) {
            $this->info('UI/UX guide already matches the component catalog.');
        } else {
            foreach ($changed as $path) {
                $this->info('Updated '.$path);
            }
        }

        if ($pending !== []) {
            $this->warn('These components still need a pattern row: '.implode(', ', $pending));
        }

        return self::SUCCESS;
    }
}
