<?php

namespace App\Http\Controllers\Api\Analytics;

use App\Http\Controllers\Controller;
use App\Models\KPIDefinition;
use Illuminate\Http\Request;

class KPIController extends Controller
{
    public function getKPIs(Request $request)
    {
        $category = $request->get('category');
        
        $query = KPIDefinition::active();
        if ($category) {
            $query->where('category', $category);
        }

        $kpis = $query->get();
        $kpiService = app(\App\Services\Analytics\KPIService::class);

        $data = $kpis->map(function ($kpi) use ($kpiService) {
            $status = $kpiService->getKPIStatus($kpi);
            return [
                'id' => $kpi->id,
                'name' => $kpi->name,
                'code' => $kpi->code,
                'unit' => $kpi->unit,
                ...$status,
            ];
        });

        return response()->json($data);
    }

    public function getKPITrend($kpiId, Request $request)
    {
        $kpi = KPIDefinition::findOrFail($kpiId);
        $days = $request->get('days', 30);

        $kpiService = app(\App\Services\Analytics\KPIService::class);
        $trend = $kpiService->getKPITrend($kpi, $days);

        return response()->json([
            'kpi' => $kpi,
            ...$trend,
        ]);
    }
}
