<?php

namespace App\Livewire\Dashboard\Widgets;

use App\Models\Invoice;
use Livewire\Component;

class OutstandingBalance extends Component
{
    public float $total = 0;
    public int $invoiceCount = 0;
    public int $overdueDays = 30;

    #[\Livewire\Attributes\Computed]
    public function balanceData()
    {
        $invoices = Invoice::whereIn('status', ['pending', 'partial', 'overdue'])
            ->get();

        $this->total = $invoices->sum('balance');
        $this->invoiceCount = $invoices->count();

        $overdue = $invoices->filter(fn ($i) => now()->isAfter($i->due_date));

        return [
            'total_outstanding' => $this->total,
            'invoice_count' => $this->invoiceCount,
            'overdue_amount' => $overdue->sum('balance'),
            'overdue_count' => $overdue->count(),
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.widgets.outstanding-balance', [
            'data' => $this->balanceData,
        ]);
    }
}
