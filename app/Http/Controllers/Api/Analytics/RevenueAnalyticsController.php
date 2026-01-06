<?php

namespace App\Http\Controllers\Api\Analytics;

use App\Http\Controllers\Controller;
use App\Models\RevenueAnalytics;
use Illuminate\Http\Request;

class RevenueAnalyticsController extends Controller
{
    public function getDailyRevenue(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());
        $branchId = $request->get('branch_id');

        $data = RevenueAnalytics::query()
            ->whereBetween('date', [$startDate, $endDate]);

        if ($branchId) {
            $data->where('branch_id', $branchId);
        }

        $revenue = $data->orderBy('date')->get();

        return response()->json([
            'labels' => $revenue->pluck('date')->map->format('M d'),
            'datasets' => [
                [
                    'label' => 'Daily Revenue',
                    'data' => $revenue->pluck('total_revenue'),
                ]
            ]
        ]);
    }

    public function getRevenueByDepartment(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        $data = RevenueAnalytics::whereBetween('date', [$startDate, $endDate])
            ->with('department')
            ->groupBy('department_id')
            ->selectRaw('department_id, SUM(total_revenue) as total')
            ->get();

        return response()->json([
            'labels' => $data->pluck('department.name'),
            'datasets' => [
                [
                    'label' => 'Revenue by Department',
                    'data' => $data->pluck('total'),
                ]
            ]
        ]);
    }

    public function getPaymentMethods(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        $data = RevenueAnalytics::whereBetween('date', [$startDate, $endDate])->get();

        $breakdown = [];
        foreach ($data as $record) {
            if ($record->payment_method_breakdown) {
                foreach ($record->payment_method_breakdown as $method => $amount) {
                    $breakdown[$method] = ($breakdown[$method] ?? 0) + $amount;
                }
            }
        }

        return response()->json([
            'labels' => array_keys($breakdown),
            'datasets' => [
                [
                    'label' => 'Payment Methods',
                    'data' => array_values($breakdown),
                ]
            ]
        ]);
    }
}
