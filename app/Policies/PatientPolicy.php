<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Patient;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('patients.view');
    }

    public function view(User $user, Patient $patient): bool
    {
        // Log data access for HIPAA compliance
        app('App\Services\Audit\DataAccessLogService')->logAccess(
            $patient->id,
            'Patient',
            $patient->id,
            'view'
        );

        return $user->hasPermissionTo('patients.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('patients.create');
    }

    public function update(User $user, Patient $patient): bool
    {
        return $user->hasPermissionTo('patients.edit');
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $user->hasPermissionTo('patients.delete') && $user->isAdmin();
    }

    public function exportData(User $user, Patient $patient): bool
    {
        return $user->hasPermissionTo('patients.export');
    }

    public function viewSensitive(User $user, Patient $patient): bool
    {
        return $user->hasPermissionTo('patients.view_sensitive');
    }
}
