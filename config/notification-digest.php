<?php

return [
    'enabled' => filter_var(env('LAB_NOTIFICATION_DIGEST_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_NOTIFICATION_DIGEST_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_NOTIFICATION_DIGEST_TIMEOUT', 5),
];
