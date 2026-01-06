<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PrescriptionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_id',
        'drug_id',
        'dosage',
        'frequency',
        'duration_days',
        'quantity',
        'instructions',
        'is_dispensed',
        'dispensed_quantity',
        'dispensed_by',
        'dispensed_at',
    ];

    protected $casts = [
        'is_dispensed' => 'boolean',
        'dispensed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function drug(): BelongsTo
    {
        return $this->belongsTo(Drug::class);
    }

    public function dispensedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispensed_by');
    }

    public function dispensingLogs(): HasMany
    {
        return $this->hasMany(DispensingLog::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('is_dispensed', false);
    }

    public function scopeDispensed(Builder $query): Builder
    {
        return $query->where('is_dispensed', true);
    }
}
