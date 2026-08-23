<?php

return [
    'enabled' => filter_var(env('LAB_TENANT_CONFIG_ROLLOUT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TENANT_CONFIG_ROLLOUT_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_TENANT_CONFIG_ROLLOUT_TTL_SECONDS', 3600),
];
