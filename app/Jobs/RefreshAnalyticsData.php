<?php

namespace App\Jobs;

use App\Services\Analytics\PatientAnalyticsService;
use App\Services\Analytics\RevenueAnalyticsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RefreshAnalyticsData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        // Refresh patient analytics
        app(PatientAnalyticsService::class)->refreshPatientAnalytics();

        // Refresh revenue analytics for last 30 days
        $revService = app(RevenueAnalyticsService::class);
        for ($i = 0; $i < 30; $i++) {
            $revService->calculateDailyRevenue(\Carbon\Carbon::now()->subDays($i));
        }
    }
}
