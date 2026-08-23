<?php

return [
    'enabled' => filter_var(env('LAB_NOTIFICATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_NOTIFICATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_NOTIFICATION_TIMEOUT', 5),
    'title' => 'README — Multi-channel Notification',
    'patterns' => 'Pattern/Policy theo domain',
    'invariant' => 'README — Multi-channel Notification phải giữ invariant domain đã mô tả trong tài liệu.',
    'database' => true,
];
