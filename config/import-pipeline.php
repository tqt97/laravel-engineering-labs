<?php

return [
    'enabled' => filter_var(env('LAB_IMPORT_PIPELINE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_IMPORT_PIPELINE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_IMPORT_PIPELINE_TIMEOUT', 5),
];
