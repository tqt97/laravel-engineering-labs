<?php

return [
    'enabled' => filter_var(env('LAB_COUPON_CONCURRENCY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_COUPON_CONCURRENCY_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_COUPON_CONCURRENCY_TTL_SECONDS', 3600),
];
