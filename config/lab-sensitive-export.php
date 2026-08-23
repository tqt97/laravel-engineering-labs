<?php

return [
    'enabled' => filter_var(env('LAB_SENSITIVE_EXPORT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SENSITIVE_EXPORT_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_SENSITIVE_EXPORT_TTL_SECONDS', 3600),
];
