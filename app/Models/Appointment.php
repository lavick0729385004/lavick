<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'appointment_number',
        'patient_id',
        'doctor_id',
        'department_id',
        'appointment_date',
        'appointment_time',
        'duration_minutes',
        'type',
        'status',
        'reason',
        'notes',
        'rescheduled_from',
        'cancelled_reason',
    ];

    /**
     * @var array<int, string>
     */
    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot method to generate unique appointment number
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (!$model->appointment_number) {
                $lastAppointment = self::latest('id')->first();
                $nextNumber = ($lastAppointment?->id ?? 0) + 1;
                $model->appointment_number = 'APT-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Get the patient
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the doctor
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the department
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the appointment this was rescheduled from
     */
    public function rescheduledFromAppointment(): BelongsTo
    {
        return $this->belongsTo(self::class, 'rescheduled_from');
    }

    /**
     * Get the datetime combined
     */
    public function getScheduledDateTimeAttribute(): \DateTime
    {
        return \DateTime::createFromFormat(
            'Y-m-d H:i',
            $this->appointment_date . ' ' . $this->appointment_time
        );
    }

    /**
     * Scope for upcoming appointments
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('appointment_date', '>=', now()->date)
            ->whereIn('status', ['scheduled', 'confirmed']);
    }

    /**
     * Scope for today's appointments
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('appointment_date', now()->date);
    }

    /**
     * Scope for filtering by status
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for filtering by doctor
     */
    public function scopeForDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Scope for filtering by patient
     */
    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Scope for filtering by department
     */
    public function scopeForDepartment(Builder $query, int $departmentId): Builder
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeByDateRange(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('appointment_date', [$startDate, $endDate]);
    }

    /**
     * Scope for filtering by type
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }
}
