<?php

namespace App\Livewire\Pharmacy;

use App\Models\Patient;
use App\Models\Prescription;
use Livewire\Component;

class PrescriptionHistory extends Component
{
    public Patient $patient;
    public string $statusFilter = '';

    public function render()
    {
        $prescriptions = Prescription::where('patient_id', $this->patient->id)
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->with(['doctor', 'items.drug', 'items.dispensingLogs'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.pharmacy.prescription-history', [
            'prescriptions' => $prescriptions,
        ]);
    }
}
