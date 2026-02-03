<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // Ici tu ajouteras ton Cron
        $schedule->command('sync:postgres-firebase')
                 ->everyFiveMinutes()
                 ->appendOutputTo(storage_path('logs/sync_postgres_firebase.log'));
    }

    protected function commands()
    {
        // Charge toutes les commandes dans app/Console/Commands
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
