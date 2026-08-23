<?php

return [
    'enabled' => filter_var(env('LAB_READ_REPLICA_LAG_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_READ_REPLICA_LAG_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_READ_REPLICA_LAG_TTL_SECONDS', 3600),
];
