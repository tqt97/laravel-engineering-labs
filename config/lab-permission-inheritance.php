<?php

return [
    'enabled' => filter_var(env('LAB_PERMISSION_INHERITANCE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PERMISSION_INHERITANCE_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_PERMISSION_INHERITANCE_TTL_SECONDS', 3600),
];
