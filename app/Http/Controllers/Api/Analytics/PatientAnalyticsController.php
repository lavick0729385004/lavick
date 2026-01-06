<?php

namespace App\Http\Controllers\Api\Analytics;

use App\Http\Controllers\Controller;
use App\Models\PatientAnalytics;
use Illuminate\Http\Request;

class PatientAnalyticsController extends Controller
{
    public function getRiskAnalysis(Request $request)
    {
        $riskLevels = [
            'low' => PatientAnalytics::where('risk_score', '<', 30)->count(),
            'medium' => PatientAnalytics::whereBetween('risk_score', [30, 70])->count(),
            'high' => PatientAnalytics::where('risk_score', '>', 70)->count(),
        ];

        return response()->json([
            'labels' => ['Low Risk', 'Medium Risk', 'High Risk'],
            'datasets' => [
                [
                    'label' => 'Patient Risk Distribution',
                    'data' => [
                        $riskLevels['low'],
                        $riskLevels['medium'],
                        $riskLevels['high'],
                    ],
                ]
            ]
        ]);
    }

    public function getChurnRisk(Request $request)
    {
        $atRisk = PatientAnalytics::churnRisk()->count();
        $stable = PatientAnalytics::where('churn_probability', '<=', 60)->count();

        return response()->json([
            'labels' => ['At Risk of Churning', 'Stable'],
            'datasets' => [
                [
                    'label' => 'Churn Risk',
                    'data' => [$atRisk, $stable],
                ]
            ]
        ]);
    }

    public function getValueDistribution(Request $request)
    {
        $data = PatientAnalytics::selectRaw('
            COUNT(CASE WHEN lifetime_value < 100000 THEN 1 END) as low,
            COUNT(CASE WHEN lifetime_value BETWEEN 100000 AND 500000 THEN 1 END) as medium,
            COUNT(CASE WHEN lifetime_value > 500000 THEN 1 END) as high
        ')->first();

        return response()->json([
            'labels' => ['Low Value', 'Medium Value', 'High Value'],
            'datasets' => [
                [
                    'label' => 'Patient Lifetime Value',
                    'data' => [$data->low, $data->medium, $data->high],
                ]
            ]
        ]);
    }
}
