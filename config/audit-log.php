<?php

return [
    'enabled' => filter_var(env('LAB_AUDIT_LOG_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_AUDIT_LOG_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_AUDIT_LOG_TIMEOUT', 5),
];
