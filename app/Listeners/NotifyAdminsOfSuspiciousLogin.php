<?php

namespace App\Listeners;

use App\Events\SuspiciousLoginAttempt;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotifyAdminsOfSuspiciousLogin implements ShouldQueue
{
    public function handle(SuspiciousLoginAttempt $event): void
    {
        $admins = User::role(['Super Admin', 'Admin'])->get();

        foreach ($admins as $admin) {
            SystemNotification::create([
                'user_id' => $admin->id,
                'title' => 'Suspicious Login Attempt',
                'message' => "Suspicious login attempt detected for {$event->email} from IP {$event->ipAddress}. Reason: {$event->reason}",
                'type' => 'warning',
                'action_url' => route('admin.login-logs.index'),
            ]);
        }
    }
}
