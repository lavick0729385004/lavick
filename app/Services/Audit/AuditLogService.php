<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    public function log($modelClass, $modelId, $event, $oldValues = null, $newValues = null, $tags = [])
    {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'auditable_type' => $modelClass,
            'auditable_id' => $modelId,
            'event' => $event,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->url(),
            'method' => request()->method(),
            'tags' => $tags,
        ]);
    }

    public function getChanges($modelClass, $modelId)
    {
        return AuditLog::where('auditable_type', $modelClass)
            ->where('auditable_id', $modelId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUserActivity($userId, $days = 30)
    {
        return AuditLog::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getEventLog($event, $days = 30)
    {
        return AuditLog::where('event', $event)
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function cleanup($daysOld = 365)
    {
        return AuditLog::where('created_at', '<', now()->subDays($daysOld))->delete();
    }

    public function export($modelClass, $modelId)
    {
        return AuditLog::where('auditable_type', $modelClass)
            ->where('auditable_id', $modelId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($log) => [
                'timestamp' => $log->created_at,
                'user' => $log->user?->name,
                'event' => $log->event,
                'changes' => [
                    'old' => $log->old_values,
                    'new' => $log->new_values,
                ],
                'ip_address' => $log->ip_address,
            ])
            ->toArray();
    }
}
