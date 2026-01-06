<?php

namespace App\Jobs;

use App\Models\Patient;
use App\Services\Analytics\AnalyticsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RefreshPatientAnalyticsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(AnalyticsService $analyticsService): void
    {
        Patient::chunk(100, function ($patients) use ($analyticsService) {
            foreach ($patients as $patient) {
                $analyticsService->calculatePatientAnalytics($patient->id);
            }
        });
    }
}
