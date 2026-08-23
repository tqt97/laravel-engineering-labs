<?php

return [
    'enabled' => filter_var(env('LAB_API_RETRY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_API_RETRY_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_API_RETRY_TIMEOUT', 5),
    'title' => 'Retry External API',
    'patterns' => 'Decorator, Retry, Circuit Breaker',
    'invariant' => 'Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.',
    'database' => false,
];
