<?php

return [
    'enabled' => filter_var(env('LAB_PAYMENT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PAYMENT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PAYMENT_TIMEOUT', 5),
];
