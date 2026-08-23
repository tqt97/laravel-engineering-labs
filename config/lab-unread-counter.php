<?php

return [
    'enabled' => filter_var(env('LAB_UNREAD_COUNTER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_UNREAD_COUNTER_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_UNREAD_COUNTER_TTL_SECONDS', 3600),
];
