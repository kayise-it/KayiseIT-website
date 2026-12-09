<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * @return array<int, class-string>
     */
    protected function bootstrappers()
    {
        $bootstrappers = parent::bootstrappers();
        $after = \Illuminate\Foundation\Bootstrap\HandleExceptions::class;
        $i = array_search($after, $bootstrappers, true);

        if ($i === false) {
            $bootstrappers[] = \App\Bootstrap\SuppressPhpDeprecations::class;
        } else {
            array_splice($bootstrappers, $i + 1, 0, [\App\Bootstrap\SuppressPhpDeprecations::class]);
        }

        return $bootstrappers;
    }

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('lmis:sync-outbox')->everyMinute();
        $schedule->command('social:dispatch-due')->everyMinute();
        $schedule->command('social:refresh-tokens')->hourly();
        $schedule->command('announcements:archive-expired')->daily();
        $schedule->command('contracts:process-deadlines')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('contracts:purge-archives')->daily()->withoutOverlapping();
        $schedule->command('documents:remind')->dailyAt('07:30')->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
