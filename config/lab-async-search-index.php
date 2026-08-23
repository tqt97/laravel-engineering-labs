<?php

return [
    'enabled' => filter_var(env('LAB_ASYNC_SEARCH_INDEX_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ASYNC_SEARCH_INDEX_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_ASYNC_SEARCH_INDEX_TTL_SECONDS', 3600),
];
