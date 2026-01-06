<?php

namespace App\Reports\Billing;

use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;

class DailyCollectionsReport
{
    public function generate(Carbon $date = null): array
    {
        $date = $date ?? now();
        $startOfDay = $date->clone()->startOfDay();
        $endOfDay = $date->clone()->endOfDay();

        $payments = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$startOfDay, $endOfDay])
            ->with('invoice', 'patient')
            ->get();

        $byGateway = $payments->groupBy('gateway')->map(fn ($group) => [
            'count' => $group->count(),
            'total' => $group->sum('amount'),
            'average' => $group->avg('amount'),
        ]);

        $byPaymentMethod = $payments->groupBy('payment_method')->map(fn ($group) => [
            'count' => $group->count(),
            'total' => $group->sum('amount'),
        ]);

        return [
            'date' => $date->toDateString(),
            'total_collections' => $payments->sum('amount'),
            'transaction_count' => $payments->count(),
            'average_transaction' => $payments->avg('amount') ?? 0,
            'by_gateway' => $byGateway,
            'by_payment_method' => $byPaymentMethod,
            'payments' => $payments->map(fn ($p) => [
                'payment_number' => $p->payment_number,
                'invoice_number' => $p->invoice?->invoice_number,
                'patient_name' => $p->patient?->full_name,
                'amount' => $p->amount,
                'gateway' => $p->gateway,
                'time' => $p->paid_at->format('H:i'),
            ]),
        ];
    }

    public function export($format = 'pdf')
    {
        // Implementation for exporting to PDF, Excel, etc.
    }
}
