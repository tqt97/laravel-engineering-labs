<?php

return [
    'enabled' => filter_var(env('LAB_CART_EXPIRY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CART_EXPIRY_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_CART_EXPIRY_TTL_SECONDS', 3600),
];
