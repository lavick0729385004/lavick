<?php

namespace App\Livewire\EHR;

use App\Models\Patient;
use Livewire\Component;

class HealthRecordTimeline extends Component
{
    public Patient $patient;

    public function mount(Patient $patient): void
    {
        $this->patient = $patient;
    }

    public function render()
    {
        $healthRecords = $this->patient->healthRecords()
            ->with('createdBy', 'visit')
            ->latest()
            ->get();

        return view('livewire.ehr.health-record-timeline', [
            'healthRecords' => $healthRecords,
        ]);
    }
}
