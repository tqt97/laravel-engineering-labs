<?php

return [
    'enabled' => filter_var(env('LAB_API_RETRY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_API_RETRY_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_API_RETRY_TIMEOUT', 5),
];
