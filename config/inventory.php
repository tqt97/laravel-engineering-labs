<?php

return [
    'enabled' => filter_var(env('LAB_INVENTORY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_INVENTORY_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_INVENTORY_TIMEOUT', 5),
];
