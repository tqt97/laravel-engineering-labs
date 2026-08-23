<?php

return [
    'enabled' => filter_var(env('LAB_BULK_DELETE_UNDO_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BULK_DELETE_UNDO_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_BULK_DELETE_UNDO_TTL_SECONDS', 3600),
];
