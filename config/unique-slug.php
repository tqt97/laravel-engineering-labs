<?php

return [
    'enabled' => filter_var(env('LAB_UNIQUE_SLUG_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_UNIQUE_SLUG_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_UNIQUE_SLUG_TIMEOUT', 5),
    'title' => 'Sinh Slug duy nhất dưới concurrency',
    'patterns' => 'Database Constraint, Retry, Deterministic Policy',
    'invariant' => 'Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.',
    'database' => true,
];
