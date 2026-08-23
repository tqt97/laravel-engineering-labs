<?php

return [
    'enabled' => filter_var(env('LAB_IMPORT_PREVIEW_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_IMPORT_PREVIEW_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_IMPORT_PREVIEW_TTL_SECONDS', 3600),
];
