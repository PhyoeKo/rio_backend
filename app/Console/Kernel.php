<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('live:send')->everyMinute();
        $schedule->command('game:delete')->daily();
        // Background fetch: pulls HtayAPI every minute and caches result.
        // Frontend ALWAYS reads from cache — never calls HtayAPI directly.
        $schedule->command('htay:fetch')->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
