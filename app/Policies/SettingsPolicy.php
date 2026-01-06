<?php

namespace App\Policies;

use App\Models\User;

class SettingsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('settings.view');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('settings.edit') && $user->isAdmin();
    }

    public function updateSystem(User $user): bool
    {
        return $user->hasPermissionTo('settings.system') && $user->hasRole('Super Admin');
    }
}
