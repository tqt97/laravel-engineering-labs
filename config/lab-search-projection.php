<?php

return [
    'enabled' => filter_var(env('LAB_SEARCH_PROJECTION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SEARCH_PROJECTION_MODE', 'safe'),
];
