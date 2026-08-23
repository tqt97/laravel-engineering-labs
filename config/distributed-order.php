<?php

return [
    'enabled' => filter_var(env('LAB_DISTRIBUTED_ORDER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DISTRIBUTED_ORDER_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_DISTRIBUTED_ORDER_TIMEOUT', 5),
];
