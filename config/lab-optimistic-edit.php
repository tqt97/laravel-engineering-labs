<?php

return [
    'enabled' => filter_var(env('LAB_OPTIMISTIC_EDIT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_OPTIMISTIC_EDIT_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_OPTIMISTIC_EDIT_TTL_SECONDS', 3600),
];
