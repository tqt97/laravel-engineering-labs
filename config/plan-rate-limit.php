<?php

return [
    'enabled' => filter_var(env('LAB_PLAN_RATE_LIMIT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PLAN_RATE_LIMIT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PLAN_RATE_LIMIT_TIMEOUT', 5),
];
