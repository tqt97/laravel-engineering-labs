<?php

return [
    'enabled' => filter_var(env('LAB_HIGH_SCALE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_HIGH_SCALE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_HIGH_SCALE_TIMEOUT', 5),
];
