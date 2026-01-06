<?php

return [
    'enabled' => true,
    'retention_days' => 90,
    'export_timeout_seconds' => 300,
    'supported_formats' => ['pdf', 'excel', 'csv'],
    'max_file_size_mb' => 100,
    'queue_large_exports' => true,
    'large_export_threshold_rows' => 10000,
    'storage_disk' => 'local',
    'report_path' => 'reports',
    'temp_path' => 'temp',
];
