<?php

return [
    'enabled' => filter_var(env('LAB_EVENT_SCHEMA_VERSIONING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_EVENT_SCHEMA_VERSIONING_MODE', 'safe'),
];
