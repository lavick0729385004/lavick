<?php

namespace App\Livewire\Dashboard;

use App\Models\Ward;
use Livewire\Component;

class DepartmentOccupancy extends Component
{
    public function render()
    {
        $wards = Ward::with('department')
            ->get()
            ->map(function ($ward) {
                return [
                    'name' => $ward->name,
                    'department' => $ward->department->name,
                    'total_beds' => $ward->total_beds,
                    'available_beds' => $ward->available_beds,
                    'occupied_beds' => $ward->total_beds - $ward->available_beds,
                    'occupancy_percentage' => $ward->total_beds > 0 
                        ? round((($ward->total_beds - $ward->available_beds) / $ward->total_beds) * 100, 2)
                        : 0,
                ];
            });

        return view('livewire.dashboard.department-occupancy', [
            'wards' => $wards,
        ]);
    }
}
