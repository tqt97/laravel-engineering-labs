<?php

return [
    'enabled' => filter_var(env('LAB_SHIPPING_FEE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SHIPPING_FEE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SHIPPING_FEE_TIMEOUT', 5),
];
