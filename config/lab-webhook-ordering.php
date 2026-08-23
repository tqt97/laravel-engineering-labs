<?php

return [
    'enabled' => filter_var(env('LAB_WEBHOOK_ORDERING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_WEBHOOK_ORDERING_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_WEBHOOK_ORDERING_TTL_SECONDS', 3600),
];
