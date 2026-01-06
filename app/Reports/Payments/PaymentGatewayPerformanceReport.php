<?php

namespace App\Reports\Payments;

use App\Models\Payment;

class PaymentGatewayPerformanceReport
{
    public function generate(): array
    {
        $payments = Payment::with('gatewayLogs')
            ->whereNotNull('gateway')
            ->get();

        $byGateway = $payments->groupBy('gateway')->map(function ($group) {
            $completed = $group->where('status', 'completed');
            $failed = $group->where('status', 'failed');

            return [
                'total_transactions' => $group->count(),
                'successful' => $completed->count(),
                'failed' => $failed->count(),
                'success_rate' => $group->count() > 0 
                    ? round(($completed->count() / $group->count()) * 100, 2)
                    : 0,
                'total_amount' => $group->sum('amount'),
                'average_transaction' => $group->avg('amount') ?? 0,
            ];
        });

        return [
            'report_date' => now()->toDateString(),
            'overall_success_rate' => $payments->count() > 0
                ? round(($payments->where('status', 'completed')->count() / $payments->count()) * 100, 2)
                : 0,
            'gateways' => $byGateway,
        ];
    }
}
