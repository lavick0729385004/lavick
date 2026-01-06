<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visit extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'visit_number',
        'patient_id',
        'appointment_id',
        'visit_type',
        'admission_date',
        'discharge_date',
        'ward_id',
        'bed_id',
        'attending_doctor_id',
        'status',
        'discharge_summary',
    ];

    /**
     * @var array<int, string>
     */
    protected $casts = [
        'admission_date' => 'datetime',
        'discharge_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot method to generate unique visit number
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (!$model->visit_number) {
                $lastVisit = self::latest('id')->first();
                $nextNumber = ($lastVisit?->id ?? 0) + 1;
                $model->visit_number = 'VST-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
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
     * Get the appointment
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Get the ward
     */
    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    /**
     * Get the bed
     */
    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    /**
     * Get the attending doctor
     */
    public function attendingDoctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'attending_doctor_id');
    }

    /**
     * Get all vitals recorded during this visit
     */
    public function vitals(): HasMany
    {
        return $this->hasMany(PatientVital::class);
    }

    /**
     * Get all health records for this visit
     */
    public function healthRecords(): HasMany
    {
        return $this->hasMany(ElectronicHealthRecord::class);
    }

    /**
     * Get the length of stay in days
     */
    public function getLengthOfStayAttribute(): int
    {
        $endDate = $this->discharge_date ?? now();

        return $this->admission_date->diffInDays($endDate);
    }

    /**
     * Scope for active visits
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for inpatient visits
     */
    public function scopeInpatient(Builder $query): Builder
    {
        return $query->where('visit_type', 'inpatient');
    }

    /**
     * Scope for outpatient visits
     */
    public function scopeOutpatient(Builder $query): Builder
    {
        return $query->where('visit_type', 'outpatient');
    }

    /**
     * Scope for filtering by patient
     */
    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Scope for filtering by doctor
     */
    public function scopeForDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('attending_doctor_id', $doctorId);
    }

    /**
     * Scope for filtering by ward
     */
    public function scopeForWard(Builder $query, int $wardId): Builder
    {
        return $query->where('ward_id', $wardId);
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeByDateRange(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('admission_date', [$startDate, $endDate]);
    }
}
