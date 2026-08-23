<?php

return [
    'enabled' => filter_var(env('LAB_STOCK_ALERT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_STOCK_ALERT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_STOCK_ALERT_TIMEOUT', 5),
];
