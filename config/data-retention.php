<?php

return [
    'enabled' => (bool) env('LAB_DATA_RETENTION_ENABLED', true),
    'demo_mode' => env('LAB_DATA_RETENTION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_DATA_RETENTION_TIMEOUT', 5),
    'title' => 'Data Retention & Purge',
    'patterns' => 'Policy, State, Batch Job',
    'invariant' => 'Chỉ record vượt retention window và không có legal hold mới được purge.',
    'database' => true,
];
