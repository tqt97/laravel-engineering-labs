<?php

return [
    'enabled' => filter_var(env('LAB_NOTIFICATION_PREFERENCE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_NOTIFICATION_PREFERENCE_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_NOTIFICATION_PREFERENCE_TTL_SECONDS', 3600),
];
