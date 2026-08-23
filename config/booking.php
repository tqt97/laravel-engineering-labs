<?php

return [
    'enabled' => filter_var(env('LAB_BOOKING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BOOKING_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_BOOKING_TIMEOUT', 5),
    'title' => 'README — Booking / Concurrency',
    'patterns' => 'Pattern/Policy theo domain',
    'invariant' => '“Axis of change nằm ở đâu, state owner là ai, invariant nào phải được bảo vệ, failure boundary ở đâu, và abstraction nào là nhỏ nhất nhưng đủ để giải quyết nó.”',
    'database' => true,
];
