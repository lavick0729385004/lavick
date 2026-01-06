<?php

namespace App\Livewire\Lab;

use App\Models\Patient;
use App\Models\LabOrder;
use Livewire\Component;
use Livewire\WithPagination;

class PatientLabHistory extends Component
{
    use WithPagination;

    public Patient $patient;
    public string $statusFilter = '';

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $orders = LabOrder::where('patient_id', $this->patient->id)
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->with(['items.labTest', 'doctor'])
            ->orderBy('ordered_at', 'desc')
            ->paginate(10);

        return view('livewire.lab.patient-lab-history', [
            'orders' => $orders,
        ]);
    }
}
