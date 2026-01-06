<?php

namespace App\Livewire\Appointment;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use Livewire\Component;

class AppointmentScheduler extends Component
{
    public ?int $patientId = null;

    public ?int $doctorId = null;

    public ?int $departmentId = null;

    public ?string $appointmentDate = null;

    public ?string $appointmentTime = null;

    public int $durationMinutes = 30;

    public string $type = 'consultation';

    public string $reason = '';

    public string $notes = '';

    public array $availableDoctors = [];

    public function mount(?int $patientId = null): void
    {
        $this->patientId = $patientId;
    }

    public function updatingDepartmentId(): void
    {
        $this->doctorId = null;
        $this->availableDoctors = [];
    }

    public function updatedDepartmentId(): void
    {
        if ($this->departmentId) {
            $this->availableDoctors = Doctor::query()
                ->where('status', 'active')
                ->get()
                ->map(fn ($doctor) => [
                    'id' => $doctor->id,
                    'name' => $doctor->user->name,
                    'specialization' => $doctor->specialization,
                ])
                ->toArray();
        }
    }

    public function scheduleAppointment(): void
    {
        $this->validate([
            'patientId' => 'required|exists:patients,id',
            'doctorId' => 'required|exists:doctors,id',
            'departmentId' => 'required|exists:departments,id',
            'appointmentDate' => 'required|date|after_or_equal:today',
            'appointmentTime' => 'required|date_format:H:i',
            'durationMinutes' => 'required|integer|min:15|max:480',
            'type' => 'required|in:consultation,follow_up,emergency,procedure',
            'reason' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        Appointment::create([
            'patient_id' => $this->patientId,
            'doctor_id' => $this->doctorId,
            'department_id' => $this->departmentId,
            'appointment_date' => $this->appointmentDate,
            'appointment_time' => $this->appointmentTime,
            'duration_minutes' => $this->durationMinutes,
            'type' => $this->type,
            'status' => 'scheduled',
            'reason' => $this->reason,
            'notes' => $this->notes,
        ]);

        $this->resetForm();
        $this->dispatch('notify', 'Appointment scheduled successfully');
        $this->dispatch('appointmentCreated');
    }

    public function resetForm(): void
    {
        $this->patientId = null;
        $this->doctorId = null;
        $this->departmentId = null;
        $this->appointmentDate = null;
        $this->appointmentTime = null;
        $this->durationMinutes = 30;
        $this->type = 'consultation';
        $this->reason = '';
        $this->notes = '';
    }

    public function render()
    {
        return view('livewire.appointment.appointment-scheduler', [
            'patients' => Patient::active()->get(),
            'departments' => Department::active()->get(),
            'doctors' => $this->availableDoctors,
        ]);
    }
}
