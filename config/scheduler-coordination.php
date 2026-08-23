<?php

return [
    'enabled' => (bool) env('LAB_SCHEDULER_COORDINATION_ENABLED', true),
    'demo_mode' => env('LAB_SCHEDULER_COORDINATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SCHEDULER_COORDINATION_TIMEOUT', 5),
    'title' => 'Scheduler Coordination & Distributed Lock',
    'patterns' => 'Lock, Lease, Singleton Job',
    'invariant' => 'Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.',
    'database' => false,
];
