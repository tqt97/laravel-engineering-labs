<?php

return [
    'enabled' => filter_var(env('LAB_PLAN_RATE_LIMIT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PLAN_RATE_LIMIT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PLAN_RATE_LIMIT_TIMEOUT', 5),
    'title' => 'Rate Limit theo gói user',
    'patterns' => 'Strategy, Policy',
    'invariant' => 'Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.',
    'database' => true,
];
