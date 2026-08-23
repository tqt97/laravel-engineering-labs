<?php

return [
    'enabled' => filter_var(env('LAB_SOFT_DELETE_LIFECYCLE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SOFT_DELETE_LIFECYCLE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SOFT_DELETE_LIFECYCLE_TIMEOUT', 5),
];
