<?php

return [
    'enabled' => filter_var(env('LAB_SESSION_DEVICE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SESSION_DEVICE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SESSION_DEVICE_TIMEOUT', 5),
];
