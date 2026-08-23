<?php

return [
    'enabled' => filter_var(env('LAB_DOCUMENT_ACCESS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DOCUMENT_ACCESS_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_DOCUMENT_ACCESS_TIMEOUT', 5),
];
