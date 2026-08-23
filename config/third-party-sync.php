<?php

return [
    'enabled' => filter_var(env('LAB_THIRD_PARTY_SYNC_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_THIRD_PARTY_SYNC_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_THIRD_PARTY_SYNC_TIMEOUT', 5),
];
