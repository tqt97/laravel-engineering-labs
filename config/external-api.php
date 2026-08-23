<?php

return [
    'enabled' => filter_var(env('LAB_EXTERNAL_API_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_EXTERNAL_API_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_EXTERNAL_API_TIMEOUT', 5),
];
