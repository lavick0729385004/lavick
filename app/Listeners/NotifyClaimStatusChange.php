<?php

namespace App\Listeners;

use App\Events\ClaimStatusChanged;
use App\Notifications\ClaimStatusChangedNotification;
use Illuminate\Support\Facades\Notification;

class NotifyClaimStatusChange
{
    public function handle(ClaimStatusChanged $event): void
    {
        $claim = $event->claim;
        $patient = $claim->patientInsurance->patient;

        Notification::send($patient, new ClaimStatusChangedNotification($claim, $event->newStatus));

        // Also notify accounts team for approved claims
        if ($event->newStatus === 'approved') {
            $accountsUsers = User::whereHas('roles', function ($q) {
                $q->where('name', 'accounts');
            })->get();

            Notification::send($accountsUsers, new ClaimApprovedNotification($claim));
        }
    }
}
