<?php

namespace App\Reports\Clinical;

use App\Reports\BaseReport;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class PatientVisitsReport extends BaseReport
{
    protected function query(): Builder
    {
        return Appointment::with('patient', 'doctor', 'department')
            ->whereBetween('appointment_date', [
                Carbon::parse($this->filters['start_date'] ?? now()->startOfMonth()),
                Carbon::parse($this->filters['end_date'] ?? now()->endOfMonth()),
            ]);
    }

    protected function columns(): array
    {
        return [
            ['key' => 'patient_name', 'label' => 'Patient', 'type' => 'string'],
            ['key' => 'patient_phone', 'label' => 'Phone', 'type' => 'string'],
            ['key' => 'appointment_date', 'label' => 'Visit Date', 'type' => 'date'],
            ['key' => 'doctor_name', 'label' => 'Doctor', 'type' => 'string'],
            ['key' => 'department', 'label' => 'Department', 'type' => 'string'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'string'],
        ];
    }

    protected function filters(): array
    {
        return [
            'start_date' => ['type' => 'date', 'label' => 'Start Date'],
            'end_date' => ['type' => 'date', 'label' => 'End Date'],
            'department' => ['type' => 'select', 'label' => 'Department'],
            'doctor' => ['type' => 'select', 'label' => 'Doctor'],
        ];
    }

    public function getSummary(): array
    {
        $data = $this->generate();
        
        return [
            'total_visits' => $data->count(),
            'completed_visits' => $data->where('status', 'completed')->count(),
            'no_shows' => $data->where('status', 'no_show')->count(),
        ];
    }
}
