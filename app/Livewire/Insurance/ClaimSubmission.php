<?php

namespace App\Livewire\Insurance;

use App\Models\InsuranceClaim;
use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithFileUploads;

class ClaimSubmission extends Component
{
    use WithFileUploads;

    public ?int $invoiceId = null;
    public ?int $patientInsuranceId = null;
    public ?int $preauthorizationId = null;
    public array $supportingDocuments = [];
    public string $notes = '';
    public bool $showModal = false;

    protected $rules = [
        'invoiceId' => 'required|exists:invoices,id',
        'patientInsuranceId' => 'required|exists:patient_insurances,id',
        'notes' => 'nullable|string|max:500',
    ];

    public function submitClaim()
    {
        $this->validate();

        try {
            $invoice = Invoice::find($this->invoiceId);
            
            if (!$invoice) {
                $this->addError('invoiceId', 'Invoice not found');
                return;
            }

            $claim = InsuranceClaim::create([
                'invoice_id' => $invoice->id,
                'patient_insurance_id' => $this->patientInsuranceId,
                'preauthorization_id' => $this->preauthorizationId,
                'claim_amount' => $invoice->total_amount,
                'status' => 'draft',
                'supporting_documents' => [],
            ]);

            session()->flash('message', 'Claim created successfully');
            $this->showModal = false;
            $this->dispatch('claim-submitted', ['claim_id' => $claim->id]);
        } catch (\Exception $e) {
            $this->addError('general', 'Failed to create claim: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.insurance.claim-submission');
    }
}
