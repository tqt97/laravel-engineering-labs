<?php

return [
    'enabled' => filter_var(env('LAB_LOGIN_LOCKOUT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_LOGIN_LOCKOUT_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_LOGIN_LOCKOUT_TTL_SECONDS', 3600),
];
