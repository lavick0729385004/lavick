<?php

namespace App\Livewire\Dashboard;

use App\Models\Patient;
use Livewire\Component;

class RecentPatients extends Component
{
    public function render()
    {
        $patients = Patient::query()
            ->latest()
            ->limit(10)
            ->get();

        return view('livewire.dashboard.recent-patients', [
            'patients' => $patients,
        ]);
    }
}
