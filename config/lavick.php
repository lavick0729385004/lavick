<?php

return [
    'app_name' => env('APP_NAME', 'Lavick HMS'),
    
    'modules' => [
        'patients' => 'Patient Management',
        'appointments' => 'Appointments',
        'ehr' => 'Electronic Health Records',
        'vitals' => 'Vitals & Observations',
        'pharmacy' => 'Pharmacy',
        'inventory' => 'Inventory Management',
        'lab' => 'Laboratory',
        'billing' => 'Billing & Invoices',
        'payments' => 'Payment Processing',
        'insurance' => 'Insurance Management',
        'users' => 'User Management',
        'settings' => 'System Settings',
        'reports' => 'Reports & Analytics',
    ],

    'password_policy' => [
        'min_length' => 12,
        'require_uppercase' => true,
        'require_lowercase' => true,
        'require_numbers' => true,
        'require_special_chars' => true,
        'max_age_days' => 90,
        'history_count' => 5,
    ],

    'session' => [
        'max_sessions_per_user' => 3,
        'timeout_minutes' => 60,
        'force_logout_inactive' => false,
    ],

    'audit' => [
        'enabled' => true,
        'retention_days' => 2555, // ~7 years HIPAA compliance
        'log_sensitive_data' => false,
    ],

    'two_factor' => [
        'enabled' => true,
        'required_roles' => ['Super Admin', 'Admin', 'Billing Officer'],
        'backup_codes_count' => 10,
    ],

    'hipaa' => [
        'enabled' => true,
        'data_retention_years' => 7,
        'log_all_access' => true,
        'require_access_reason' => true,
    ],
];
