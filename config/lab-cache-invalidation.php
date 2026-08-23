<?php

return [
    'enabled' => filter_var(env('LAB_CACHE_INVALIDATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CACHE_INVALIDATION_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_CACHE_INVALIDATION_TTL_SECONDS', 3600),
];
