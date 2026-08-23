<?php

return [
    'enabled' => filter_var(env('LAB_PRICING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PRICING_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PRICING_TIMEOUT', 5),
    'title' => 'README — Pricing Engine',
    'patterns' => 'Pattern/Policy theo domain',
    'invariant' => '“Axis of change nằm ở đâu, state owner là ai, invariant nào phải được bảo vệ, failure boundary ở đâu, và abstraction nào là nhỏ nhất nhưng đủ để giải quyết nó.”',
    'database' => true,
];
