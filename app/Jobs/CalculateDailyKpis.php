<?php

namespace App\Jobs;

use App\Models\KpiDefinition;
use App\Models\KpiSnapshot;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CalculateDailyKpis implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $kpis = KpiDefinition::active()->get();
        $today = Carbon::today();

        foreach ($kpis as $kpi) {
            try {
                $value = \DB::selectOne($kpi->calculation_query);

                KpiSnapshot::create([
                    'kpi_definition_id' => $kpi->id,
                    'value' => $value->result ?? 0,
                    'period_type' => 'daily',
                    'period_date' => $today,
                ]);

            } catch (\Exception $e) {
                \Log::error("KPI calculation failed for {$kpi->code}: " . $e->getMessage());
            }
        }
    }
}
