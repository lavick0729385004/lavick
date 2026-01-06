<?php

namespace App\Livewire\Dashboard\Widgets;

use App\Models\Payment;
use Livewire\Component;

class PaymentMethodBreakdown extends Component
{
    #[\Livewire\Attributes\Computed]
    public function breakdownData()
    {
        $payments = Payment::where('status', 'completed')
            ->whereDate('paid_at', '>=', now()->subDays(30))
            ->get();

        $byMethod = $payments->groupBy('payment_method')->map(fn ($group) => [
            'method' => $group->first()->payment_method,
            'amount' => $group->sum('amount'),
            'count' => $group->count(),
            'percentage' => ($group->sum('amount') / $payments->sum('amount')) * 100,
        ]);

        return [
            'total_amount' => $payments->sum('amount'),
            'by_method' => $byMethod->values()->all(),
            'period' => 'Last 30 days',
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.widgets.payment-method-breakdown', [
            'data' => $this->breakdownData,
        ]);
    }
}
