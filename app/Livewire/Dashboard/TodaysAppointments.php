<?php

namespace App\Livewire\Dashboard;

use App\Models\Appointment;
use Livewire\Component;

class TodaysAppointments extends Component
{
    public function render()
    {
        $appointments = Appointment::query()
            ->today()
            ->with('patient', 'doctor', 'department')
            ->orderBy('appointment_time')
            ->limit(10)
            ->get();

        return view('livewire.dashboard.todays-appointments', [
            'appointments' => $appointments,
        ]);
    }
}
