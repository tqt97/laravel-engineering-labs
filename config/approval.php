<?php

return [
    'enabled' => filter_var(env('LAB_APPROVAL_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_APPROVAL_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_APPROVAL_TIMEOUT', 5),
];
