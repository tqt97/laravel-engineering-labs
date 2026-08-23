<?php

return [
    'enabled' => filter_var(env('LAB_NOTIFICATION_DIGEST_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_NOTIFICATION_DIGEST_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_NOTIFICATION_DIGEST_TIMEOUT', 5),
    'title' => 'Notification Digest & Batching',
    'patterns' => 'Collector, Strategy, Scheduler, Idempotency',
    'invariant' => 'Một item thuộc tối đa một digest delivery cho cùng policy/window.',
    'database' => true,
];
