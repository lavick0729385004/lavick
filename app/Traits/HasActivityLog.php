<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait HasActivityLog
{
    public function logActivity($event, $description = null, $data = [])
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'auditable_type' => get_class($this),
            'auditable_id' => $this->id,
            'event' => $event,
            'new_values' => array_merge(['description' => $description], $data),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->url(),
            'method' => request()->method(),
            'tags' => ['activity'],
        ]);
    }

    public function activityLogs()
    {
        return AuditLog::where('auditable_type', get_class($this))
            ->where('auditable_id', $this->id)
            ->where('tags', 'like', '%activity%')
            ->orderBy('created_at', 'desc');
    }
}
