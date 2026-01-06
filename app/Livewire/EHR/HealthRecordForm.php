<?php

namespace App\Livewire\EHR;

use App\Models\ElectronicHealthRecord;
use App\Models\Patient;
use App\Models\Visit;
use Livewire\Component;

class HealthRecordForm extends Component
{
    public ?int $patientId = null;

    public ?int $visitId = null;

    public string $chiefComplaint = '';

    public string $presentIllness = '';

    public string $physicalExamination = '';

    public string $diagnosis = '';

    public string $treatmentPlan = '';

    public string $doctorNotes = '';

    public function mount(?int $patientId = null, ?int $visitId = null): void
    {
        $this->patientId = $patientId;
        $this->visitId = $visitId;
    }

    public function createHealthRecord(): void
    {
        $this->validate([
            'patientId' => 'required|exists:patients,id',
            'chiefComplaint' => 'required|string|max:500',
            'presentIllness' => 'nullable|string|max:2000',
            'physicalExamination' => 'nullable|string|max:2000',
            'diagnosis' => 'nullable|string|max:1000',
            'treatmentPlan' => 'nullable|string|max:2000',
            'doctorNotes' => 'nullable|string|max:2000',
        ]);

        ElectronicHealthRecord::create([
            'patient_id' => $this->patientId,
            'visit_id' => $this->visitId,
            'chief_complaint' => $this->chiefComplaint,
            'present_illness' => $this->presentIllness,
            'physical_examination' => $this->physicalExamination,
            'diagnosis' => $this->diagnosis,
            'treatment_plan' => $this->treatmentPlan,
            'doctor_notes' => $this->doctorNotes,
            'created_by' => auth()->id(),
        ]);

        $this->resetForm();
        $this->dispatch('notify', 'Health record created successfully');
        $this->dispatch('healthRecordCreated');
    }

    public function resetForm(): void
    {
        $this->chiefComplaint = '';
        $this->presentIllness = '';
        $this->physicalExamination = '';
        $this->diagnosis = '';
        $this->treatmentPlan = '';
        $this->doctorNotes = '';
    }

    public function render()
    {
        $patient = $this->patientId ? Patient::findOrFail($this->patientId) : null;
        $visit = $this->visitId ? Visit::findOrFail($this->visitId) : null;

        return view('livewire.ehr.health-record-form', [
            'patient' => $patient,
            'visit' => $visit,
        ]);
    }
}
