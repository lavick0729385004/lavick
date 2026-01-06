<?php

namespace App\Services\Analytics;

use App\Models\KPIDefinition;
use App\Models\KPISnapshot;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class KPIService
{
    public function calculateKPI(KPIDefinition $kpi, Carbon $date = null, $branchId = null): KPISnapshot
    {
        $date = $date ?? now()->startOfDay();
        
        $value = DB::selectOne($kpi->calculation_query, [
            'date' => $date->toDateString(),
            'branch_id' => $branchId,
        ]);

        return KPISnapshot::updateOrCreate(
            [
                'kpi_definition_id' => $kpi->id,
                'period_type' => 'daily',
                'period_date' => $date->toDateString(),
                'branch_id' => $branchId,
            ],
            [
                'value' => $value->value ?? 0,
            ]
        );
    }

    public function calculateAllKPIs(Carbon $date = null, $branchId = null): void
    {
        $kpis = KPIDefinition::active()->get();

        foreach ($kpis as $kpi) {
            $this->calculateKPI($kpi, $date, $branchId);
        }
    }

    public function getKPITrend(KPIDefinition $kpi, int $days = 30): array
    {
        $snapshots = KPISnapshot::where('kpi_definition_id', $kpi->id)
            ->where('period_type', 'daily')
            ->whereBetween('period_date', [
                now()->subDays($days),
                now(),
            ])
            ->orderBy('period_date')
            ->get();

        return [
            'labels' => $snapshots->pluck('period_date')->map->format('M d'),
            'data' => $snapshots->pluck('value'),
        ];
    }

    public function getKPIStatus(KPIDefinition $kpi): array
    {
        $current = $kpi->latestSnapshot();
        $previous = KPISnapshot::where('kpi_definition_id', $kpi->id)
            ->where('period_date', '<', $current?->period_date ?? now())
            ->latest('period_date')
            ->first();

        $currentValue = $current->value ?? 0;
        $previousValue = $previous->value ?? 0;
        $change = $previousValue > 0 ? (($currentValue - $previousValue) / $previousValue) * 100 : 0;

        $status = 'neutral';
        if ($kpi->trend_direction === 'up_good') {
            $status = $change > 0 ? 'positive' : 'negative';
        } else {
            $status = $change < 0 ? 'positive' : 'negative';
        }

        return [
            'value' => $currentValue,
            'target' => $kpi->target_value,
            'variance' => $kpi->target_value ? (($currentValue - $kpi->target_value) / $kpi->target_value) * 100 : 0,
            'change' => $change,
            'status' => $status,
            'period_date' => $current->period_date ?? now(),
        ];
    }
}
