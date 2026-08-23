<?php

return [
    'enabled' => filter_var(env('LAB_FEATURE_FLAG_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FEATURE_FLAG_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_FEATURE_FLAG_TIMEOUT', 5),
];
