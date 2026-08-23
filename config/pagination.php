<?php

return [
    'enabled' => filter_var(env('LAB_PAGINATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PAGINATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PAGINATION_TIMEOUT', 5),
];
