<?php

namespace App\Listeners;

use App\Events\UserCreated;
use Illuminate\Contracts\Queue\ShouldQueue;

class AssignDefaultRole implements ShouldQueue
{
    public function handle(UserCreated $event): void
    {
        // Assign default role if not already assigned
        if (!$event->user->hasAnyRole(['Super Admin', 'Admin', 'Doctor', 'Nurse', 'Pharmacist'])) {
            $event->user->assignRole('Receptionist');
        }
    }
}
