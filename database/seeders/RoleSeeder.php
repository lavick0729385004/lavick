<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Super Admin - Full system access
        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);
        $superAdmin->syncPermissions(Permission::all());

        // Admin - Management access except system settings
        $admin = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);
        $adminPerms = Permission::whereNotIn('name', [
            'settings.system',
            'users.delete',
        ])->get();
        $admin->syncPermissions($adminPerms);

        // Doctor
        $doctor = Role::firstOrCreate([
            'name' => 'Doctor',
            'guard_name' => 'web',
        ]);
        $doctor->syncPermissions(Permission::whereIn('name', [
            'patients.view',
            'patients.view_sensitive',
            'patients.edit',
            'appointments.view',
            'appointments.create',
            'appointments.update',
            'ehr.view',
            'ehr.create',
            'ehr.edit',
            'vitals.view',
            'vitals.create',
            'vitals.edit',
            'reports.view_clinical',
            'reports.export',
        ])->get());

        // Nurse
        $nurse = Role::firstOrCreate([
            'name' => 'Nurse',
            'guard_name' => 'web',
        ]);
        $nurse->syncPermissions(Permission::whereIn('name', [
            'patients.view',
            'appointments.view',
            'appointments.update',
            'ehr.view',
            'vitals.view',
            'vitals.create',
            'vitals.edit',
        ])->get());

        // Pharmacist
        $pharmacist = Role::firstOrCreate([
            'name' => 'Pharmacist',
            'guard_name' => 'web',
        ]);
        $pharmacist->syncPermissions(Permission::whereIn('name', [
            'patients.view',
            'pharmacy.view',
            'pharmacy.create',
            'pharmacy.edit',
            'pharmacy.approve',
            'drugs.view',
            'drugs.edit',
            'inventory.view',
        ])->get());

        // Lab Technician
        $labTech = Role::firstOrCreate([
            'name' => 'Lab Technician',
            'guard_name' => 'web',
        ]);
        $labTech->syncPermissions(Permission::whereIn('name', [
            'patients.view',
            'lab.view',
            'lab.create',
            'lab.edit',
            'lab.approve',
            'reports.view_clinical',
        ])->get());

        // Receptionist
        $receptionist = Role::firstOrCreate([
            'name' => 'Receptionist',
            'guard_name' => 'web',
        ]);
        $receptionist->syncPermissions(Permission::whereIn('name', [
            'patients.view',
            'patients.create',
            'appointments.view',
            'appointments.create',
            'appointments.update',
            'billing.view',
        ])->get());

        // Billing Officer
        $billingOfficer = Role::firstOrCreate([
            'name' => 'Billing Officer',
            'guard_name' => 'web',
        ]);
        $billingOfficer->syncPermissions(Permission::whereIn('name', [
            'patients.view',
            'billing.view',
            'billing.create',
            'billing.edit',
            'billing.void',
            'payments.view',
            'payments.create',
            'payments.refund',
            'insurance.view',
            'reports.view_financial',
            'reports.export',
        ])->get());

        // Inventory Manager
        $inventoryMgr = Role::firstOrCreate([
            'name' => 'Inventory Manager',
            'guard_name' => 'web',
        ]);
        $inventoryMgr->syncPermissions(Permission::whereIn('name', [
            'inventory.view',
            'inventory.create',
            'inventory.edit',
            'inventory.delete',
            'drugs.view',
            'drugs.create',
            'drugs.edit',
            'reports.view_operational',
        ])->get());

        // HR Manager
        $hrManager = Role::firstOrCreate([
            'name' => 'HR Manager',
            'guard_name' => 'web',
        ]);
        $hrManager->syncPermissions(Permission::whereIn('name', [
            'users.view',
            'users.create',
            'users.edit',
            'users.manage_roles',
            'attendance.view',
            'attendance.edit',
            'leave.view',
            'leave.approve',
            'reports.view_operational',
        ])->get());

        // Accountant
        $accountant = Role::firstOrCreate([
            'name' => 'Accountant',
            'guard_name' => 'web',
        ]);
        $accountant->syncPermissions(Permission::whereIn('name', [
            'billing.view',
            'payments.view',
            'insurance.view',
            'reports.view_financial',
            'reports.export',
        ])->get());

        // Department Head
        $deptHead = Role::firstOrCreate([
            'name' => 'Department Head',
            'guard_name' => 'web',
        ]);
        $deptHead->syncPermissions(Permission::whereIn('name', [
            'patients.view',
            'appointments.view',
            'ehr.view',
            'vitals.view',
            'lab.view',
            'pharmacy.view',
            'users.view',
            'attendance.view',
            'leave.view',
            'reports.view_clinical',
            'reports.view_operational',
            'reports.export',
        ])->get());

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
