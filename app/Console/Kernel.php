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
        $schedule->call(function () {
            app(\App\Http\Controllers\web_api\UserController::class)->processAbandonedCarts();
        })->hourly();

        // MEDIA_DISK=s3: backstop for uploads the request hook missed (needs the Laravel scheduler cron)
        $schedule->command("media:offload --limit=200")->everyFiveMinutes()->withoutOverlapping();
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
