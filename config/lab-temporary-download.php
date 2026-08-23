<?php

return [
    'enabled' => filter_var(env('LAB_TEMPORARY_DOWNLOAD_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TEMPORARY_DOWNLOAD_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_TEMPORARY_DOWNLOAD_TTL_SECONDS', 3600),
];
