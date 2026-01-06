<?php

namespace App\Livewire\Dashboard;

use App\Models\Patient;
use Livewire\Component;

class PatientStatistics extends Component
{
    public function render()
    {
        $totalPatients = Patient::count();
        $activePatients = Patient::active()->count();
        $newThisMonth = Patient::byDateRange(now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString())->count();

        $byGender = Patient::query()
            ->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();

        return view('livewire.dashboard.patient-statistics', [
            'totalPatients' => $totalPatients,
            'activePatients' => $activePatients,
            'newThisMonth' => $newThisMonth,
            'byGender' => $byGender,
        ]);
    }
}
