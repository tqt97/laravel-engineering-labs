<?php

return [
    'enabled' => filter_var(env('LAB_ORDER_EVENTS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ORDER_EVENTS_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_ORDER_EVENTS_TIMEOUT', 5),
];
