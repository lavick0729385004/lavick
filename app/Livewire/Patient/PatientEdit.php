<?php

namespace App\Livewire\Patient;

use App\Models\Patient;
use Livewire\Component;

class PatientEdit extends Component
{
    public Patient $patient;

    public string $firstName = '';

    public string $lastName = '';

    public string $phone = '';

    public string $email = '';

    public string $address = '';

    public string $city = '';

    public string $county = '';

    public string $emergencyContactName = '';

    public string $emergencyContactPhone = '';

    public string $status = '';

    public function mount(Patient $patient): void
    {
        $this->patient = $patient;
        $this->firstName = $patient->first_name;
        $this->lastName = $patient->last_name;
        $this->phone = $patient->phone;
        $this->email = $patient->email;
        $this->address = $patient->address;
        $this->city = $patient->city;
        $this->county = $patient->county;
        $this->emergencyContactName = $patient->emergency_contact_name;
        $this->emergencyContactPhone = $patient->emergency_contact_phone;
        $this->status = $patient->status;
    }

    public function update(): void
    {
        $this->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'phone' => 'required|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'county' => 'nullable|string',
            'emergencyContactName' => 'required|string',
            'emergencyContactPhone' => 'required|string',
            'status' => 'required|in:active,inactive,deceased',
        ]);

        $this->patient->update([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'city' => $this->city,
            'county' => $this->county,
            'emergency_contact_name' => $this->emergencyContactName,
            'emergency_contact_phone' => $this->emergencyContactPhone,
            'status' => $this->status,
        ]);

        $this->dispatch('notify', 'Patient updated successfully');
    }

    public function render()
    {
        return view('livewire.patient.patient-edit');
    }
}
