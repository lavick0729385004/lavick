<?php

namespace App\Livewire\Patient;

use App\Models\Patient;
use App\Models\PatientVital;
use Livewire\Component;

class VitalsRecorder extends Component
{
    public Patient $patient;

    public ?int $visitId = null;

    public ?int $systolic = null;

    public ?int $diastolic = null;

    public ?int $pulseRate = null;

    public ?float $temperature = null;

    public ?int $respiratoryRate = null;

    public ?int $oxygenSaturation = null;

    public ?float $weight = null;

    public ?float $height = null;

    public function mount(Patient $patient, ?int $visitId = null): void
    {
        $this->patient = $patient;
        $this->visitId = $visitId;
    }

    public function recordVitals(): void
    {
        $this->validate([
            'systolic' => 'nullable|integer|min:60|max:250',
            'diastolic' => 'nullable|integer|min:40|max:150',
            'pulseRate' => 'nullable|integer|min:30|max:200',
            'temperature' => 'nullable|numeric|min:35|max:42',
            'respiratoryRate' => 'nullable|integer|min:5|max:50',
            'oxygenSaturation' => 'nullable|integer|min:0|max:100',
            'weight' => 'nullable|numeric|min:1|max:500',
            'height' => 'nullable|numeric|min:1|max:300',
        ]);

        PatientVital::create([
            'patient_id' => $this->patient->id,
            'visit_id' => $this->visitId,
            'blood_pressure_systolic' => $this->systolic,
            'blood_pressure_diastolic' => $this->diastolic,
            'pulse_rate' => $this->pulseRate,
            'temperature' => $this->temperature,
            'respiratory_rate' => $this->respiratoryRate,
            'oxygen_saturation' => $this->oxygenSaturation,
            'weight' => $this->weight,
            'height' => $this->height,
            'recorded_by' => auth()->id(),
            'recorded_at' => now(),
        ]);

        $this->resetForm();
        $this->dispatch('notify', 'Vitals recorded successfully');
    }

    public function resetForm(): void
    {
        $this->systolic = null;
        $this->diastolic = null;
        $this->pulseRate = null;
        $this->temperature = null;
        $this->respiratoryRate = null;
        $this->oxygenSaturation = null;
        $this->weight = null;
        $this->height = null;
    }

    public function render()
    {
        return view('livewire.patient.vitals-recorder', [
            'recentVitals' => $this->patient->vitals()->latest('recorded_at')->limit(5)->get(),
        ]);
    }
}
