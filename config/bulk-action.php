<?php

return [
    'enabled' => filter_var(env('LAB_BULK_ACTION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BULK_ACTION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_BULK_ACTION_TIMEOUT', 5),
];
