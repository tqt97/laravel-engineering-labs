<?php

return [
    'enabled' => filter_var(env('LAB_API_VERSIONING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_API_VERSIONING_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_API_VERSIONING_TIMEOUT', 5),
];
