<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AuditCleanupCommand extends Command
{
    protected $signature = 'lavick:audit-cleanup';
    protected $description = 'Archive or delete audit logs older than retention period';

    public function handle(): int
    {
        $this->info('Cleaning up old audit logs...');

        $retentionDays = config('audit.retention.days', 2555);
        $cutoffDate = Carbon::now()->subDays($retentionDays);

        $deleted = AuditLog::where('created_at', '<', $cutoffDate)->delete();

        $this->info("Deleted {$deleted} audit logs older than {$retentionDays} days");
        $this->info("Cutoff date: {$cutoffDate->format('Y-m-d')}");

        return 0;
    }
}
