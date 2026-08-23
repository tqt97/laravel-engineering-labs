<?php

return [
    'enabled' => filter_var(env('LAB_PAGINATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PAGINATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PAGINATION_TIMEOUT', 5),
    'title' => 'Pagination ổn định cho dữ liệu lớn',
    'patterns' => 'Query Object, Cursor Pagination, Stable Ordering',
    'invariant' => 'Pagination phải có ordering deterministic; cursor không được dựa trên cột không ổn định.',
    'database' => true,
];
