<?php

return [
    'enabled' => filter_var(env('LAB_LARGE_EXPORT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_LARGE_EXPORT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_LARGE_EXPORT_TIMEOUT', 5),
];
