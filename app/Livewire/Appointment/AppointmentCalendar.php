<?php

namespace App\Livewire\Appointment;

use App\Models\Appointment;
use Livewire\Component;

class AppointmentCalendar extends Component
{
    public string $currentMonth;

    public int $currentYear;

    public array $appointments = [];

    public function mount(): void
    {
        $this->currentMonth = now()->format('m');
        $this->currentYear = now()->format('Y');
        $this->loadAppointments();
    }

    public function previousMonth(): void
    {
        $date = \DateTime::createFromFormat('m-Y', $this->currentMonth . '-' . $this->currentYear);
        $date->modify('-1 month');
        $this->currentMonth = $date->format('m');
        $this->currentYear = $date->format('Y');
        $this->loadAppointments();
    }

    public function nextMonth(): void
    {
        $date = \DateTime::createFromFormat('m-Y', $this->currentMonth . '-' . $this->currentYear);
        $date->modify('+1 month');
        $this->currentMonth = $date->format('m');
        $this->currentYear = $date->format('Y');
        $this->loadAppointments();
    }

    public function loadAppointments(): void
    {
        $startDate = "{$this->currentYear}-{$this->currentMonth}-01";
        $endDate = date('Y-m-t', strtotime($startDate));

        $this->appointments = Appointment::query()
            ->with('patient', 'doctor')
            ->byDateRange($startDate, $endDate)
            ->get()
            ->groupBy(fn ($apt) => $apt->appointment_date)
            ->toArray();
    }

    public function getMonthNameAttribute(): string
    {
        return date('F', strtotime("{$this->currentYear}-{$this->currentMonth}-01"));
    }

    public function render()
    {
        return view('livewire.appointment.appointment-calendar', [
            'monthName' => date('F', strtotime("{$this->currentYear}-{$this->currentMonth}-01")),
            'appointments' => $this->appointments,
            'daysInMonth' => cal_days_in_month(CAL_GREGORIAN, (int)$this->currentMonth, (int)$this->currentYear),
            'firstDayOfMonth' => date('N', strtotime("{$this->currentYear}-{$this->currentMonth}-01")) - 1,
        ]);
    }
}
