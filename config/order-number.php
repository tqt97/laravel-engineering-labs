<?php

return [
    'enabled' => filter_var(env('LAB_ORDER_NUMBER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ORDER_NUMBER_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_ORDER_NUMBER_TIMEOUT', 5),
];
