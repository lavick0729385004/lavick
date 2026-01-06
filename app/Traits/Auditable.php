<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            self::logAudit($model, 'created');
        });

        static::updated(function ($model) {
            self::logAudit($model, 'updated', $model->getOriginal());
        });

        static::deleted(function ($model) {
            self::logAudit($model, 'deleted');
        });

        static::restored(function ($model) {
            self::logAudit($model, 'restored');
        });
    }

    protected static function logAudit($model, $event, $oldValues = null)
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'auditable_type' => get_class($model),
            'auditable_id' => $model->id,
            'event' => $event,
            'old_values' => $oldValues ? array_diff($oldValues, $model->getAttributes()) : null,
            'new_values' => $model->getAttributes(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->url(),
            'method' => request()->method(),
        ]);
    }

    public function auditLogs()
    {
        return AuditLog::where('auditable_type', get_class($this))
            ->where('auditable_id', $this->id)
            ->orderBy('created_at', 'desc');
    }
}
