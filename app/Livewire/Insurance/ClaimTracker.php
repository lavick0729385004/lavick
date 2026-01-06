<?php

namespace App\Livewire\Insurance;

use App\Models\InsuranceClaim;
use Livewire\Component;
use Livewire\WithPagination;

class ClaimTracker extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public ?int $patientId = null;

    protected $queryString = ['search', 'status'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function approveClaim(InsuranceClaim $claim)
    {
        if (auth()->user()->can('approve-claims')) {
            $claim->update([
                'status' => 'approved',
                'approved_amount' => $claim->claim_amount,
                'reviewed_at' => now(),
            ]);

            session()->flash('message', 'Claim approved');
            $this->dispatch('claim-updated');
        }
    }

    public function rejectClaim(InsuranceClaim $claim, string $reason)
    {
        if (auth()->user()->can('approve-claims')) {
            $claim->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'reviewed_at' => now(),
            ]);

            session()->flash('message', 'Claim rejected');
            $this->dispatch('claim-updated');
        }
    }

    public function render()
    {
        $query = InsuranceClaim::query();

        if ($this->search) {
            $query->where('claim_number', 'like', "%{$this->search}%")
                ->orWhereHas('patientInsurance.patient', fn ($q) => 
                    $q->where('full_name', 'like', "%{$this->search}%")
                );
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->patientId) {
            $query->whereHas('patientInsurance', fn ($q) => 
                $q->where('patient_id', $this->patientId)
            );
        }

        $claims = $query
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.insurance.claim-tracker', [
            'claims' => $claims,
        ]);
    }
}
