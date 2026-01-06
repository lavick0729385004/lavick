<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('users.view');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->hasPermissionTo('users.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('users.create') && $user->isAdmin();
    }

    public function update(User $user, Role $role): bool
    {
        // Cannot modify system roles
        if ($role->name === 'Super Admin' && !$user->hasRole('Super Admin')) {
            return false;
        }

        return $user->hasPermissionTo('users.edit') && $user->isAdmin();
    }

    public function delete(User $user, Role $role): bool
    {
        // Cannot delete system roles
        if (in_array($role->name, ['Super Admin', 'Admin'])) {
            return false;
        }

        return $user->hasPermissionTo('users.delete') && $user->isAdmin();
    }
}
