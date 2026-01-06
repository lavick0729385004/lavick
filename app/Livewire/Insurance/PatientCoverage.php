<?php

namespace App\Livewire\Insurance;

use App\Models\Patient;
use App\Models\PatientInsurance;
use Livewire\Component;

class PatientCoverage extends Component
{
    public Patient $patient;
    public array $insurances = [];
    public bool $showAddInsurance = false;

    protected $rules = [
        'insurances.*.insurance_company_id' => 'required|exists:insurance_companies,id',
        'insurances.*.scheme_id' => 'required|exists:insurance_schemes,id',
        'insurances.*.member_number' => 'required|unique:patient_insurances,member_number',
        'insurances.*.policy_number' => 'required|unique:patient_insurances,policy_number',
        'insurances.*.coverage_limit' => 'required|numeric|min:1',
    ];

    public function mount(Patient $patient)
    {
        $this->patient = $patient;
    }

    public function addInsurance()
    {
        $this->showAddInsurance = true;
        $this->insurances[] = [
            'insurance_company_id' => null,
            'scheme_id' => null,
            'member_number' => '',
            'policy_number' => '',
            'coverage_limit' => 0,
            'valid_from' => now()->date(),
            'valid_to' => now()->addYear()->date(),
        ];
    }

    public function saveInsurance()
    {
        $this->validate();

        try {
            foreach ($this->insurances as $insurance) {
                if ($insurance['insurance_company_id'] ?? null) {
                    PatientInsurance::create([
                        'patient_id' => $this->patient->id,
                        'insurance_company_id' => $insurance['insurance_company_id'],
                        'scheme_id' => $insurance['scheme_id'],
                        'member_number' => $insurance['member_number'],
                        'policy_number' => $insurance['policy_number'],
                        'coverage_limit' => $insurance['coverage_limit'],
                        'valid_from' => $insurance['valid_from'],
                        'valid_to' => $insurance['valid_to'],
                        'status' => 'active',
                    ]);
                }
            }

            session()->flash('message', 'Insurance added successfully');
            $this->showAddInsurance = false;
            $this->insurances = [];
        } catch (\Exception $e) {
            $this->addError('general', 'Failed to add insurance: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $patientInsurances = $this->patient->insurances()
            ->with('insuranceCompany', 'scheme')
            ->get();

        return view('livewire.insurance.patient-coverage', [
            'patientInsurances' => $patientInsurances,
        ]);
    }
}
