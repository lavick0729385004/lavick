<?php

namespace App\Services\Analytics;

use App\Models\RevenueAnalytics;
use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;

class RevenueAnalyticsService
{
    public function calculateDailyRevenue($date = null, $branchId = null)
    {
        $date = $date ? Carbon::parse($date) : now();

        $payments = Payment::whereDate('created_at', $date->toDateString());

        if ($branchId) {
            $payments = $payments->whereHas('invoice', fn($q) => $q->where('branch_id', $branchId));
        }

        $paymentsByMethod = $payments->selectRaw('method, SUM(amount) as total')
            ->groupBy('method')
            ->pluck('total', 'method')
            ->toArray();

        $totalRevenue = collect($paymentsByMethod)->sum();
        $totalPatients = $payments->distinct('patient_id')->count();

        RevenueAnalytics::updateOrCreate(
            [
                'date' => $date->toDateString(),
                'branch_id' => $branchId,
                'department_id' => null,
            ],
            [
                'total_revenue' => $totalRevenue,
                'total_patients' => $totalPatients,
                'avg_revenue_per_patient' => $totalPatients > 0 ? $totalRevenue / $totalPatients : 0,
                'payment_method_breakdown' => $paymentsByMethod,
            ]
        );
    }

    public function getRevenueByDateRange(Carbon $startDate, Carbon $endDate, $branchId = null)
    {
        $query = RevenueAnalytics::whereBetween('date', [$startDate, $endDate]);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->orderBy('date')->get();
    }

    public function getMonthlyTrend($branchId = null)
    {
        $query = RevenueAnalytics::selectRaw('DATE_FORMAT(date, "%Y-%m") as month, SUM(total_revenue) as revenue')
            ->groupByRaw('DATE_FORMAT(date, "%Y-%m")');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->orderBy('month')->get();
    }

    public function getDepartmentRevenue(Carbon $date, $branchId = null)
    {
        $query = RevenueAnalytics::where('date', $date->toDateString())
            ->whereNotNull('department_id');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->with('department')
            ->orderByDesc('total_revenue')
            ->get();
    }
}
