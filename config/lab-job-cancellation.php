<?php

return [
    'enabled' => filter_var(env('LAB_JOB_CANCELLATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_JOB_CANCELLATION_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_JOB_CANCELLATION_TTL_SECONDS', 3600),
];
