<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperationalMetric extends Model
{
    protected $table = 'operational_metrics';

    protected $fillable = [
        'date',
        'branch_id',
        'metric_type',
        'value',
        'target',
        'variance',
    ];

    protected $casts = [
        'date' => 'date',
        'value' => 'decimal:2',
        'target' => 'decimal:2',
        'variance' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function scopeByDate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('metric_type', $type);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }
}
