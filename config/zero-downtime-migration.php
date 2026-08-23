<?php

return [
    'enabled' => filter_var(env('LAB_ZERO_DOWNTIME_MIGRATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ZERO_DOWNTIME_MIGRATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_ZERO_DOWNTIME_MIGRATION_TIMEOUT', 5),
];
