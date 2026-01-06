<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SavedReport extends Model
{
    protected $fillable = [
        'user_id',
        'report_definition_id',
        'name',
        'filters',
        'is_favorite',
        'is_shared',
        'shared_with',
        'schedule',
        'last_generated_at',
    ];

    protected $casts = [
        'filters' => 'array',
        'shared_with' => 'array',
        'schedule' => 'array',
        'is_favorite' => 'boolean',
        'is_shared' => 'boolean',
        'last_generated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reportDefinition(): BelongsTo
    {
        return $this->belongsTo(ReportDefinition::class);
    }

    public function generations(): HasMany
    {
        return $this->hasMany(ReportGeneration::class);
    }

    public function scheduledReports(): HasMany
    {
        return $this->hasMany(ScheduledReport::class, 'saved_report_id');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeFavorites($query)
    {
        return $query->where('is_favorite', true);
    }

    public function scopeShared($query)
    {
        return $query->where('is_shared', true);
    }
}
