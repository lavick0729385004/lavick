<?php

namespace App\Jobs;

use App\Models\KPIDefinition;
use App\Services\Analytics\KPIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CalculateDailyKPIsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(KPIService $kpiService): void
    {
        $kpis = KPIDefinition::active()->get();

        foreach ($kpis as $kpi) {
            try {
                $kpiService->calculateKPI($kpi);
            } catch (\Exception $e) {
                \Log::error("Failed to calculate KPI {$kpi->code}: " . $e->getMessage());
            }
        }
    }
}
