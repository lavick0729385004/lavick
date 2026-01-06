<?php

return [
    'enabled' => true,

    'events_tracking' => [
        'track_user_actions' => true,
        'track_report_generation' => true,
        'track_data_access' => true,
    ],

    'patient_analytics' => [
        'calculate_risk_score' => true,
        'calculate_churn_probability' => true,
        'calculate_lifetime_value' => true,
    ],

    'revenue_analytics' => [
        'daily_snapshot' => true,
        'calculate_averages' => true,
    ],

    'kpis' => [
        'auto_calculate' => true,
        'calculation_time' => '00:00', // Cron time
    ],

    'anomaly_detection' => [
        'enabled' => true,
        'sensitivity' => 2.5, // Standard deviations
    ],

    'caching' => [
        'enabled' => true,
        'ttl' => 3600, // 1 hour
        'popular_reports' => true,
    ],
];
