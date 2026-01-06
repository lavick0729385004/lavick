<?php

namespace App\Livewire\Patient;

use App\Models\Patient;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class PatientCreate extends Component
{
    use WithFileUploads;

    public int $step = 1;

    // Personal Info
    public string $firstName = '';

    public string $lastName = '';

    public string $dateOfBirth = '';

    public string $gender = '';

    public string $bloodGroup = '';

    public string $nationalId = '';

    // Contact Info
    public string $phone = '';

    public string $email = '';

    public string $address = '';

    public string $city = '';

    public string $county = '';

    // Emergency Contact
    public string $emergencyContactName = '';

    public string $emergencyContactPhone = '';

    // Medical History
    public array $medicalHistories = [];

    public string $newConditionType = '';

    public string $newConditionName = '';

    public string $newConditionSeverity = '';

    public ?string $profilePhoto = null;

    public function nextStep(): void
    {
        $this->validateStep();
        $this->step++;
    }

    public function previousStep(): void
    {
        $this->step--;
    }

    public function addMedicalHistory(): void
    {
        if ($this->newConditionName) {
            $this->medicalHistories[] = [
                'type' => $this->newConditionType,
                'name' => $this->newConditionName,
                'severity' => $this->newConditionSeverity,
            ];
            $this->newConditionType = '';
            $this->newConditionName = '';
            $this->newConditionSeverity = '';
        }
    }

    public function removeMedicalHistory(int $index): void
    {
        unset($this->medicalHistories[$index]);
        $this->medicalHistories = array_values($this->medicalHistories);
    }

    public function validateStep(): void
    {
        match ($this->step) {
            1 => $this->validate([
                'firstName' => 'required|string|max:255',
                'lastName' => 'required|string|max:255',
                'dateOfBirth' => 'required|date',
                'gender' => 'required|in:male,female,other',
                'bloodGroup' => 'nullable|string',
                'nationalId' => 'required|string|unique:patients,national_id',
            ]),
            2 => $this->validate([
                'phone' => 'required|string',
                'email' => 'nullable|email',
                'address' => 'nullable|string',
                'city' => 'nullable|string',
                'county' => 'nullable|string',
                'emergencyContactName' => 'required|string',
                'emergencyContactPhone' => 'required|string',
            ]),
            default => null,
        };
    }

    public function create(): void
    {
        $this->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'dateOfBirth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'nationalId' => 'required|string|unique:patients,national_id',
            'phone' => 'required|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'county' => 'nullable|string',
            'emergencyContactName' => 'required|string',
            'emergencyContactPhone' => 'required|string',
        ]);

        $patient = Patient::create([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'date_of_birth' => $this->dateOfBirth,
            'gender' => $this->gender,
            'blood_group' => $this->bloodGroup,
            'national_id' => $this->nationalId,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'city' => $this->city,
            'county' => $this->county,
            'emergency_contact_name' => $this->emergencyContactName,
            'emergency_contact_phone' => $this->emergencyContactPhone,
            'created_by' => auth()->id(),
        ]);

        // Create medical histories
        foreach ($this->medicalHistories as $history) {
            $patient->medicalHistories()->create([
                'condition_type' => $history['type'],
                'condition_name' => $history['name'],
                'severity' => $history['severity'],
            ]);
        }

        // Handle profile photo
        if ($this->profilePhoto) {
            $patient->update([
                'profile_photo' => $this->profilePhoto->store('patients', 'public'),
            ]);
        }

        $this->dispatch('notify', "Patient {$patient->full_name} created successfully");
        $this->redirect(route('patients.show', $patient->id));
    }

    public function render()
    {
        return view('livewire.patient.patient-create');
    }
}
