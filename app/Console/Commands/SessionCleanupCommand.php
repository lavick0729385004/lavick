<?php

namespace App\Console\Commands;

use App\Models\LoginLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SessionCleanupCommand extends Command
{
    protected $signature = 'lavick:session-cleanup';
    protected $description = 'Clear expired session records';

    public function handle(): int
    {
        $this->info('Cleaning up expired sessions...');

        // Delete sessions older than 1 month
        $deleted = LoginLog::where('created_at', '<', Carbon::now()->subMonth())->delete();

        $this->info("Deleted {$deleted} expired session records");

        return 0;
    }
}
