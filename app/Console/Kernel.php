<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Daily expiry check at 6 AM
        $schedule->command('inventory:check-expiry')
            ->dailyAt('06:00')
            ->name('check-expiry-items')
            ->withoutOverlapping();

        // Twice daily low stock check
        $schedule->command('inventory:check-low-stock')
            ->twiceDaily(6, 18)
            ->name('check-low-stock')
            ->withoutOverlapping();

        // Additional commands can be added here
        // Weekly stock valuation snapshot
        // Monthly supplier performance reports
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
