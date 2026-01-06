<?php

namespace App\Reports\Billing;

use App\Models\Invoice;

class OutstandingInvoicesReport
{
    public function generate(): array
    {
        $invoices = Invoice::whereIn('status', ['pending', 'partial', 'overdue'])
            ->with('patient', 'payments')
            ->get();

        $overdue = $invoices->filter(fn ($i) => now()->isAfter($i->due_date))->values();
        $pending = $invoices->filter(fn ($i) => $i->status === 'pending')->values();
        $partial = $invoices->filter(fn ($i) => $i->status === 'partial')->values();

        return [
            'total_outstanding' => $invoices->sum('balance'),
            'total_count' => $invoices->count(),
            'overdue_count' => $overdue->count(),
            'overdue_amount' => $overdue->sum('balance'),
            'pending_count' => $pending->count(),
            'pending_amount' => $pending->sum('balance'),
            'partial_count' => $partial->count(),
            'partial_amount' => $partial->sum('balance'),
            'invoices' => $invoices->map(fn ($inv) => [
                'invoice_number' => $inv->invoice_number,
                'patient_name' => $inv->patient->full_name,
                'total_amount' => $inv->total_amount,
                'paid_amount' => $inv->paid_amount,
                'balance' => $inv->balance,
                'due_date' => $inv->due_date->toDateString(),
                'days_overdue' => now()->diffInDays($inv->due_date, false),
                'status' => $inv->status,
            ]),
        ];
    }
}
