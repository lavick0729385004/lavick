<?php

namespace App\Console\Commands;

use App\Models\ReportGeneration;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CleanupReportsCommand extends Command
{
    protected $signature = 'lavick:report-cleanup {--days=90 : Days to retain reports}';
    protected $description = 'Clean up old generated report files';

    public function handle(): int
    {
        $days = $this->option('days');
        $cutoffDate = Carbon::now()->subDays($days);

        $this->info("Cleaning reports older than {$days} days...");

        $deleted = ReportGeneration::where('created_at', '<', $cutoffDate)
            ->where('status', 'completed')
            ->delete();

        $this->info("Deleted {$deleted} old report files");
        return 0;
    }
}
