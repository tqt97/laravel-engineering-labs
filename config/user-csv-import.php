<?php

return [
    'enabled' => filter_var(env('LAB_USER_CSV_IMPORT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_USER_CSV_IMPORT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_USER_CSV_IMPORT_TIMEOUT', 5),
];
