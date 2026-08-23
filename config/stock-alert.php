<?php

return [
    'enabled' => (bool) env('LAB_STOCK_ALERT_ENABLED', true),
    'demo_mode' => env('LAB_STOCK_ALERT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_STOCK_ALERT_TIMEOUT', 5),
    'title' => 'Low-stock Alert chống spam',
    'patterns' => 'Observer, Debounce, Idempotency',
    'invariant' => 'Một threshold crossing chỉ tạo một alert cho đến khi stock recovery rồi crossing lại.',
    'database' => true,
];
