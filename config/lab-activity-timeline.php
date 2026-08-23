<?php

return [
    'enabled' => filter_var(env('LAB_ACTIVITY_TIMELINE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ACTIVITY_TIMELINE_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_ACTIVITY_TIMELINE_TTL_SECONDS', 3600),
];
