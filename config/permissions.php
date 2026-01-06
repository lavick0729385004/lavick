<?php

return [
    'default_permissions' => [
        // PATIENT PERMISSIONS
        'patients.view' => 'View patient records',
        'patients.create' => 'Create new patient',
        'patients.edit' => 'Edit patient information',
        'patients.delete' => 'Delete patient record',
        'patients.export' => 'Export patient data',
        'patients.view_sensitive' => 'View sensitive patient data',

        // APPOINTMENT PERMISSIONS
        'appointments.view' => 'View appointments',
        'appointments.create' => 'Create appointment',
        'appointments.manage' => 'Manage appointments',
        'appointments.cancel' => 'Cancel appointments',

        // EHR PERMISSIONS
        'ehr.view' => 'View EHR',
        'ehr.create' => 'Create EHR entry',
        'ehr.edit' => 'Edit EHR',
        'ehr.delete' => 'Delete EHR entry',
        'ehr.print' => 'Print EHR',

        // VITALS PERMISSIONS
        'vitals.view' => 'View vitals',
        'vitals.record' => 'Record vitals',

        // PHARMACY PERMISSIONS
        'drugs.view' => 'View drugs',
        'drugs.manage' => 'Manage drugs',
        'prescriptions.view' => 'View prescriptions',
        'prescriptions.create' => 'Create prescription',
        'prescriptions.dispense' => 'Dispense medications',

        // INVENTORY PERMISSIONS
        'inventory.view' => 'View inventory',
        'inventory.manage' => 'Manage inventory',
        'inventory.adjust' => 'Adjust inventory',
        'purchase_orders.create' => 'Create purchase order',
        'purchase_orders.approve' => 'Approve purchase orders',

        // LAB PERMISSIONS
        'lab_tests.view' => 'View lab tests',
        'lab_tests.manage' => 'Manage lab tests',
        'lab_orders.view' => 'View lab orders',
        'lab_orders.create' => 'Create lab order',
        'lab_results.enter' => 'Enter lab results',
        'lab_results.verify' => 'Verify lab results',

        // BILLING PERMISSIONS
        'invoices.view' => 'View invoices',
        'invoices.create' => 'Create invoice',
        'invoices.edit' => 'Edit invoice',
        'invoices.void' => 'Void invoice',
        'payments.receive' => 'Receive payment',
        'payments.refund' => 'Process refund',

        // INSURANCE PERMISSIONS
        'insurance.view' => 'View insurance',
        'insurance.manage' => 'Manage insurance',
        'claims.submit' => 'Submit claims',
        'claims.process' => 'Process claims',
        'preauth.request' => 'Request pre-authorization',
        'preauth.approve' => 'Approve pre-authorization',

        // REPORTS PERMISSIONS
        'reports.view' => 'View reports',
        'reports.financial' => 'View financial reports',
        'reports.clinical' => 'View clinical reports',
        'reports.operational' => 'View operational reports',
        'reports.export' => 'Export reports',

        // USER MANAGEMENT PERMISSIONS
        'users.view' => 'View users',
        'users.create' => 'Create user',
        'users.edit' => 'Edit user',
        'users.delete' => 'Delete user',
        'users.manage_roles' => 'Manage user roles',

        // SETTINGS PERMISSIONS
        'settings.view' => 'View settings',
        'settings.edit' => 'Edit settings',
        'settings.system' => 'Modify system settings',
    ],

    'permission_groups' => [
        'patients' => ['patients.view', 'patients.create', 'patients.edit', 'patients.delete', 'patients.export', 'patients.view_sensitive'],
        'appointments' => ['appointments.view', 'appointments.create', 'appointments.manage', 'appointments.cancel'],
        'ehr' => ['ehr.view', 'ehr.create', 'ehr.edit', 'ehr.delete', 'ehr.print'],
        'vitals' => ['vitals.view', 'vitals.record'],
        'pharmacy' => ['drugs.view', 'drugs.manage', 'prescriptions.view', 'prescriptions.create', 'prescriptions.dispense'],
        'inventory' => ['inventory.view', 'inventory.manage', 'inventory.adjust', 'purchase_orders.create', 'purchase_orders.approve'],
        'lab' => ['lab_tests.view', 'lab_tests.manage', 'lab_orders.view', 'lab_orders.create', 'lab_results.enter', 'lab_results.verify'],
        'billing' => ['invoices.view', 'invoices.create', 'invoices.edit', 'invoices.void', 'payments.receive', 'payments.refund'],
        'insurance' => ['insurance.view', 'insurance.manage', 'claims.submit', 'claims.process', 'preauth.request', 'preauth.approve'],
        'reports' => ['reports.view', 'reports.financial', 'reports.clinical', 'reports.operational', 'reports.export'],
        'users' => ['users.view', 'users.create', 'users.edit', 'users.delete', 'users.manage_roles'],
        'settings' => ['settings.view', 'settings.edit', 'settings.system'],
    ],
];
