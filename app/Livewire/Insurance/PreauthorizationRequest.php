<?php

namespace App\Livewire\Insurance;

use App\Models\PatientInsurance;
use App\Models\InsurancePreauthorization;
use Livewire\Component;

class PreauthorizationRequest extends Component
{
    public ?int $patientInsuranceId = null;
    public PatientInsurance $patientInsurance;
    public ?int $visitId = null;
    public array $requestedServices = [];
    public float $estimatedAmount = 0;
    public string $status = 'pending';

    protected $rules = [
        'patientInsuranceId' => 'required|exists:patient_insurances,id',
        'visitId' => 'required|exists:visits,id',
        'requestedServices' => 'required|array|min:1',
        'estimatedAmount' => 'required|numeric|min:1',
    ];

    public function mount(PatientInsurance $patientInsurance)
    {
        $this->patientInsurance = $patientInsurance;
        $this->patientInsuranceId = $patientInsurance->id;

        if (!$patientInsurance->scheme->requires_preauthorization) {
            session()->flash('warning', 'This insurance scheme does not require pre-authorization');
        }
    }

    public function submitPreauthorization()
    {
        $this->validate();

        try {
            if ($this->estimatedAmount > $this->patientInsurance->available_coverage) {
                $this->addError('estimatedAmount', 'Amount exceeds available coverage');
                return;
            }

            $preauth = InsurancePreauthorization::create([
                'patient_insurance_id' => $this->patientInsuranceId,
                'visit_id' => $this->visitId,
                'requested_services' => $this->requestedServices,
                'estimated_amount' => $this->estimatedAmount,
                'status' => 'pending',
                'requested_by' => auth()->id(),
                'requested_at' => now(),
            ]);

            session()->flash('message', 'Pre-authorization request submitted successfully');
            $this->redirect(route('insurance.preauthorizations.show', $preauth));
        } catch (\Exception $e) {
            $this->addError('general', 'Failed to submit pre-authorization: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.insurance.preauthorization-request', [
            'availableCoverage' => $this->patientInsurance->available_coverage,
        ]);
    }
}
