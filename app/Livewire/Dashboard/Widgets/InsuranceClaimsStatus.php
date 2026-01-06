<?php

namespace App\Livewire\Dashboard\Widgets;

use App\Models\InsuranceClaim;
use Livewire\Component;

class InsuranceClaimsStatus extends Component
{
    #[\Livewire\Attributes\Computed]
    public function claimsData()
    {
        $claims = InsuranceClaim::all();

        return [
            'total' => $claims->count(),
            'approved' => $claims->where('status', 'approved')->count(),
            'pending' => $claims->where('status', 'submitted')->count(),
            'rejected' => $claims->where('status', 'rejected')->count(),
            'paid' => $claims->where('status', 'paid')->count(),
            'total_approved_amount' => $claims->where('status', 'approved')->sum('approved_amount'),
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.widgets.insurance-claims-status', [
            'data' => $this->claimsData,
        ]);
    }
}
