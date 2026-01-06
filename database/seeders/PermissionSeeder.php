<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = config('permissions');

        foreach ($permissions as $module => $perms) {
            if (is_array($perms)) {
                foreach ($perms as $permission => $description) {
                    Permission::firstOrCreate([
                        'name' => $permission,
                        'guard_name' => 'web',
                    ], [
                        'description' => $description,
                    ]);
                }
            }
        }

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
