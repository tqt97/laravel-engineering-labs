<?php

return [
    'enabled' => filter_var(env('LAB_STOCK_RESERVATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_STOCK_RESERVATION_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_STOCK_RESERVATION_TTL_SECONDS', 3600),
];
