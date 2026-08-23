<?php

return [
    'enabled' => filter_var(env('LAB_INVENTORY_TRANSFER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_INVENTORY_TRANSFER_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_INVENTORY_TRANSFER_TTL_SECONDS', 3600),
];
