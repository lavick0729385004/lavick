<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InsurancePreauthorization extends Model
{
    use HasFactory;

    protected $table = 'insurance_preauthorizations';

    protected $fillable = [
        'preauth_number',
        'patient_insurance_id',
        'visit_id',
        'requested_services',
        'estimated_amount',
        'status',
        'approved_amount',
        'approval_code',
        'requested_by',
        'approved_by',
        'requested_at',
        'responded_at',
        'valid_until',
        'denial_reason',
    ];

    protected $casts = [
        'requested_services' => 'json',
        'estimated_amount' => 'float',
        'approved_amount' => 'float',
        'requested_at' => 'datetime',
        'responded_at' => 'datetime',
        'valid_until' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (!$model->preauth_number) {
                $lastPra = self::latest('id')->first();
                $nextNumber = ($lastPra?->id ?? 0) + 1;
                $model->preauth_number = 'PRA-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function patientInsurance(): BelongsTo
    {
        return $this->belongsTo(PatientInsurance::class);
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function claims(): HasMany
    {
        return $this->hasMany(InsuranceClaim::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }
}
