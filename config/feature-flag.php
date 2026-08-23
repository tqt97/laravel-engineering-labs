<?php

return [
    'enabled' => (bool) env('LAB_FEATURE_FLAG_ENABLED', true),
    'demo_mode' => env('LAB_FEATURE_FLAG_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_FEATURE_FLAG_TIMEOUT', 5),
    'title' => 'Feature Flag',
    'patterns' => 'Strategy, Specification',
    'invariant' => 'Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.',
    'database' => true,
];
