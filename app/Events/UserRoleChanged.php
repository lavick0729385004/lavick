<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithBroadcasting;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserRoleChanged
{
    use Dispatchable, InteractsWithBroadcasting, SerializesModels;

    public User $user;
    public array $oldRoles;
    public array $newRoles;

    public function __construct(User $user, array $oldRoles, array $newRoles)
    {
        $this->user = $user;
        $this->oldRoles = $oldRoles;
        $this->newRoles = $newRoles;
    }
}
