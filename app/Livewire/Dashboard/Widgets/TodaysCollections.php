<?php

namespace App\Livewire\Dashboard\Widgets;

use App\Models\Payment;
use Livewire\Component;

class TodaysCollections extends Component
{
    public float $total = 0;
    public int $count = 0;
    public array $byGateway = [];

    #[\Livewire\Attributes\Computed]
    public function collectionData()
    {
        $payments = Payment::where('status', 'completed')
            ->whereDate('paid_at', today())
            ->get();

        $this->total = $payments->sum('amount');
        $this->count = $payments->count();
        $this->byGateway = $payments->groupBy('gateway')
            ->map(fn ($group) => [
                'gateway' => $group->first()->gateway,
                'amount' => $group->sum('amount'),
                'count' => $group->count(),
            ])
            ->values()
            ->all();

        return [
            'total' => $this->total,
            'count' => $this->count,
            'by_gateway' => $this->byGateway,
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.widgets.todays-collections', [
            'data' => $this->collectionData,
        ]);
    }
}
