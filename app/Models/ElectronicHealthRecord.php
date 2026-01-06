<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElectronicHealthRecord extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'patient_id',
        'visit_id',
        'chief_complaint',
        'present_illness',
        'physical_examination',
        'diagnosis',
        'treatment_plan',
        'doctor_notes',
        'attachments',
        'created_by',
    ];

    /**
     * @var array<int, string>
     */
    protected $casts = [
        'attachments' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the patient
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the visit
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Get the user who created this record
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope for filtering by patient
     */
    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Scope for filtering by visit
     */
    public function scopeForVisit(Builder $query, int $visitId): Builder
    {
        return $query->where('visit_id', $visitId);
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeByDateRange(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope for recent records
     */
    public function scopeRecent(Builder $query, int $limit = 10): Builder
    {
        return $query->latest()->limit($limit);
    }

    /**
     * Scope for filtering by creator
     */
    public function scopeByDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('created_by', $doctorId);
    }
}
