<?php

namespace App\Listeners;

use App\Events\UserRoleChanged;
use App\Models\AuditLog;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogRoleChange implements ShouldQueue
{
    public function handle(UserRoleChanged $event): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'auditable_type' => 'User',
            'auditable_id' => $event->user->id,
            'event' => 'updated',
            'old_values' => ['roles' => $event->oldRoles],
            'new_values' => ['roles' => $event->newRoles],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->url(),
            'method' => request()->method(),
            'tags' => ['role-change'],
        ]);
    }
}
