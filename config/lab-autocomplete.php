<?php

return [
    'enabled' => filter_var(env('LAB_AUTOCOMPLETE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_AUTOCOMPLETE_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_AUTOCOMPLETE_TTL_SECONDS', 3600),
];
