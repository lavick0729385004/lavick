<?php

namespace App\Console\Commands;

use App\Services\Analytics\AnalyticsService;
use Illuminate\Console\Command;

class RefreshAnalyticsCommand extends Command
{
    protected $signature = 'lavick:refresh-analytics';
    protected $description = 'Refresh all analytics data';

    public function handle(): int
    {
        $this->info('Refreshing analytics...');

        $analyticsService = app(AnalyticsService::class);

        // Update all patient analytics
        $patients = \App\Models\Patient::all();
        $this->withProgressBar($patients, function ($patient) use ($analyticsService) {
            $analyticsService->calculatePatientAnalytics($patient->id);
        });

        $this->info('Analytics refreshed successfully');
        return 0;
    }
}
