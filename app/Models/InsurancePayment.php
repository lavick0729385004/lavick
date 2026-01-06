<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceClaim extends Model
{
    use HasFactory;

    protected $table = 'insurance_claims';

    protected $fillable = [
        'claim_number',
        'invoice_id',
        'patient_insurance_id',
        'preauthorization_id',
        'claim_amount',
        'approved_amount',
        'status',
        'submitted_at',
        'reviewed_at',
        'paid_at',
        'rejection_reason',
        'supporting_documents',
    ];

    protected $casts = [
        'claim_amount' => 'float',
        'approved_amount' => 'float',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'paid_at' => 'datetime',
        'supporting_documents' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (!$model->claim_number) {
                $lastClaim = self::latest('id')->first();
                $nextNumber = ($lastClaim?->id ?? 0) + 1;
                $model->claim_number = 'CLM-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function patientInsurance(): BelongsTo
    {
        return $this->belongsTo(PatientInsurance::class);
    }

    public function preauthorization(): BelongsTo
    {
        return $this->belongsTo(InsurancePreauthorization::class);
    }

    public function scopeSubmitted(Builder $query): Builder
    {
        return $query->where('status', 'submitted');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->whereIn('status', ['approved', 'partial', 'paid']);
    }

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }
}
