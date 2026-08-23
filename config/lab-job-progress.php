<?php

return [
    'enabled' => filter_var(env('LAB_JOB_PROGRESS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_JOB_PROGRESS_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_JOB_PROGRESS_TTL_SECONDS', 3600),
];
