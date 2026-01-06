<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportDefinition extends Model
{
    protected $fillable = [
        'report_code',
        'name',
        'description',
        'category',
        'module',
        'query_class',
        'parameters',
        'columns',
        'default_filters',
        'sort_order',
        'is_active',
        'requires_permission',
        'created_by',
    ];

    protected $casts = [
        'parameters' => 'array',
        'columns' => 'array',
        'default_filters' => 'array',
        'is_active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function generations(): HasMany
    {
        return $this->hasMany(ReportGeneration::class);
    }

    public function savedReports(): HasMany
    {
        return $this->hasMany(SavedReport::class);
    }

    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (!$model->report_code) {
                $model->report_code = 'RPT-' . str_pad(
                    ReportDefinition::max('id') + 1,
                    5,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByModule($query, $module)
    {
        return $query->where('module', $module);
    }
}
