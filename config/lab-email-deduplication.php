<?php

return [
    'enabled' => filter_var(env('LAB_EMAIL_DEDUPLICATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_EMAIL_DEDUPLICATION_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_EMAIL_DEDUPLICATION_TTL_SECONDS', 3600),
];
