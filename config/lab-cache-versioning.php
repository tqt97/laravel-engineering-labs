<?php

return [
    'enabled' => filter_var(env('LAB_CACHE_VERSIONING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CACHE_VERSIONING_MODE', 'safe'),
];
