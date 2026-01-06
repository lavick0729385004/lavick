<?php

namespace App\Console\Commands;

use App\Models\ReportGeneration;
use Illuminate\Console\Command;

class ReportCleanupCommand extends Command
{
    protected $signature = 'lavick:report-cleanup';
    protected $description = 'Clean up old generated reports';

    public function handle()
    {
        $this->info('Cleaning up old reports...');

        $retentionDays = config('export.retention_days', 90);

        $deleted = ReportGeneration::where('created_at', '<', now()->subDays($retentionDays))
            ->where('status', 'completed')
            ->delete();

        $this->info("Deleted {$deleted} old reports");
    }
}
