<?php

return [
    'enabled' => filter_var(env('LAB_APPROVAL_DELEGATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_APPROVAL_DELEGATION_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_APPROVAL_DELEGATION_TTL_SECONDS', 3600),
];
