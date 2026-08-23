<?php

return [
    'enabled' => filter_var(env('LAB_BULK_ACTION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BULK_ACTION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_BULK_ACTION_TIMEOUT', 5),
    'title' => 'Bulk Action có Partial Result',
    'patterns' => 'Command, Chunking, Queue, Result Aggregation',
    'invariant' => 'Mỗi item có status độc lập; retry batch không được lặp side effect của item đã thành công.',
    'database' => true,
];
