<?php

return [
    'enabled' => filter_var(env('LAB_WEBHOOK_INGESTION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_WEBHOOK_INGESTION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_WEBHOOK_INGESTION_TIMEOUT', 5),
];
