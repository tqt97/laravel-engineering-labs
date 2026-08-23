<?php

return [
    'enabled' => filter_var(env('LAB_API_VERSIONING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_API_VERSIONING_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_API_VERSIONING_TIMEOUT', 5),
    'title' => 'API Versioning & Backward Compatibility',
    'patterns' => 'Adapter, DTO, Facade',
    'invariant' => 'Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.',
    'database' => false,
];
