<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Permissions Seeder
 * 
 * This seeder defines all permissions for the HMS system.
 * Use with Spatie Laravel Permissions package.
 */
class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define all permissions for HMS
        $permissions = [
            // Patient Management Permissions
            'patients.view',
            'patients.create',
            'patients.edit',
            'patients.delete',
            'patients.export',

            // Appointment Permissions
            'appointments.view',
            'appointments.create',
            'appointments.edit',
            'appointments.cancel',
            'appointments.manage',

            // Electronic Health Records
            'ehr.view',
            'ehr.create',
            'ehr.edit',
            'ehr.delete',

            // Vitals Management
            'vitals.record',
            'vitals.view',
            'vitals.edit',

            // Ward & Bed Management
            'wards.view',
            'wards.manage',
            'beds.view',
            'beds.manage',

            // Department Management
            'departments.view',
            'departments.manage',

            // Doctor Management
            'doctors.view',
            'doctors.manage',

            // Reports
            'reports.view',
            'reports.export',

            // Admin
            'admin.access',
            'users.manage',
            'settings.manage',
        ];

        // If using Spatie Laravel Permissions
        if (function_exists('permission')) {
            foreach ($permissions as $permission) {
                permission()->firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            }
        }
    }
}
