<?php

return [
    'enabled' => (bool) env('LAB_ZERO_DOWNTIME_MIGRATION_ENABLED', true),
    'demo_mode' => env('LAB_ZERO_DOWNTIME_MIGRATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_ZERO_DOWNTIME_MIGRATION_TIMEOUT', 5),
    'title' => 'Zero-downtime Database Migration',
    'patterns' => 'Expand-Contract, Backfill, Compatibility Layer',
    'invariant' => 'Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.',
    'database' => true,
];
