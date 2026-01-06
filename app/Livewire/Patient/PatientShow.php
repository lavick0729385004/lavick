<?php

namespace App\Livewire\Patient;

use App\Models\Patient;
use Livewire\Component;

class PatientShow extends Component
{
    public Patient $patient;

    public string $activeTab = 'overview';

    public function mount(Patient $patient): void
    {
        $this->patient = $patient;
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.patient.patient-show', [
            'patient' => $this->patient->load([
                'vitals' => fn ($q) => $q->latest('recorded_at')->limit(10),
                'medicalHistories' => fn ($q) => $q->active(),
                'visits' => fn ($q) => $q->latest()->limit(5),
                'appointments' => fn ($q) => $q->latest(),
                'healthRecords' => fn ($q) => $q->latest(),
            ]),
        ]);
    }
}
