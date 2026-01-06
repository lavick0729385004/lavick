<?php

namespace App\Policies;

use App\Models\User;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('reports.view');
    }

    public function viewFinancial(User $user): bool
    {
        return $user->hasPermissionTo('reports.financial');
    }

    public function viewClinical(User $user): bool
    {
        return $user->hasPermissionTo('reports.clinical');
    }

    public function viewOperational(User $user): bool
    {
        return $user->hasPermissionTo('reports.operational');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('reports.export');
    }
}
