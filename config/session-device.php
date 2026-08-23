<?php

return [
    'enabled' => filter_var(env('LAB_SESSION_DEVICE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SESSION_DEVICE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SESSION_DEVICE_TIMEOUT', 5),
    'title' => 'Quản lý Session & Thiết bị đăng nhập',
    'patterns' => 'Repository, Policy, Revocation',
    'invariant' => 'Revoke session phải có scope user/device rõ và không vô tình logout session hiện tại khi policy không yêu cầu.',
    'database' => true,
];
