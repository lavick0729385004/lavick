<?php

namespace App\Livewire\Pharmacy;

use App\Models\Prescription;
use Livewire\Component;
use Livewire\WithPagination;

class PrescriptionQueue extends Component
{
    use WithPagination;

    public string $status = 'pending';
    public string $search = '';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function markDispensed(Prescription $prescription): void
    {
        $prescription->update(['status' => 'dispensed']);
        $this->dispatch('notify', message: 'Prescription marked as dispensed');
    }

    public function render()
    {
        $prescriptions = Prescription::query()
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->search, fn($q) => 
                $q->whereHas('patient', fn($sq) => $sq->search($this->search))
            )
            ->with(['patient', 'doctor', 'items' => fn($q) => $q->where('is_dispensed', false)])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.pharmacy.prescription-queue', [
            'prescriptions' => $prescriptions,
        ]);
    }
}
