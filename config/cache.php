<?php

return [
    'enabled' => filter_var(env('LAB_CACHE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CACHE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_CACHE_TIMEOUT', 5),
];
