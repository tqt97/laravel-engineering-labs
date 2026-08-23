<?php

return [
    'enabled' => (bool) env('LAB_MODULAR_MONOLITH_ENABLED', true),
    'demo_mode' => env('LAB_MODULAR_MONOLITH_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_MODULAR_MONOLITH_TIMEOUT', 5),
    'title' => 'README — Modular Monolith',
    'patterns' => 'Pattern/Policy theo domain',
    'invariant' => '“Axis of change nằm ở đâu, state owner là ai, invariant nào phải được bảo vệ, failure boundary ở đâu, và abstraction nào là nhỏ nhất nhưng đủ để giải quyết nó.”',
    'database' => true,
];
