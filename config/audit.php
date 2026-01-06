<?php

return [
    'enabled' => env('AUDIT_ENABLED', true),

    'driver' => 'database',

    'database' => [
        'table' => 'audit_logs',
    ],

    'retention' => [
        'days' => 2555, // ~7 years for HIPAA
        'enabled' => true,
    ],

    'sensitive_fields' => [
        'password',
        'password_confirmation',
        'credit_card',
        'social_security_number',
        'national_id',
        'two_factor_secret',
    ],

    'log_requests' => [
        'enabled' => true,
        'exclude_paths' => [
            'health',
            'up',
        ],
    ],

    'log_database_changes' => [
        'enabled' => true,
        'exclude_models' => [
            'Session',
            'Cache',
        ],
    ],

    'log_authentication' => [
        'enabled' => true,
        'log_password_changes' => true,
        'log_failed_attempts' => true,
    ],

    'hipaa_compliance' => [
        'enabled' => true,
        'mask_sensitive_data' => true,
        'require_access_reason' => true,
        'data_retention_years' => 7,
    ],

    'alert_rules' => [
        'suspicious_login_attempts' => 5,
        'suspicious_timeframe_minutes' => 60,
        'mass_data_export_threshold' => 100,
    ],
];
