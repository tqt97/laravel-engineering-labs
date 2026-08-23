<?php

return [
    'enabled' => filter_var(env('LAB_FAILURE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'concurrency_requests' => (int) env('LAB_CONCURRENCY_REQUESTS', 8),
    'naive_delay_ms' => (int) env('LAB_CONCURRENCY_DELAY_MS', 120),
    'circuit_failure_threshold' => (int) env('LAB_CIRCUIT_FAILURE_THRESHOLD', 3),
    'circuit_open_seconds' => (int) env('LAB_CIRCUIT_OPEN_SECONDS', 10),
];
