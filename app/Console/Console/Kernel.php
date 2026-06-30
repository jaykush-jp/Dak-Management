<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // 🔥 Daily priority decrease
        $schedule->command('app:decrease-priority-days')->daily();

        // Optional: specific time pe run karna ho (e.g. midnight)
        // $schedule->command('app:decrease-priority-days')->dailyAt('00:00');

        // Debug ke liye (log check karne ke liye)
        // $schedule->command('app:decrease-priority-days')->daily()->appendOutputTo(storage_path('logs/scheduler.log'));
    }
}
