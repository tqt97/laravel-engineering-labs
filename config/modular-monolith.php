<?php

return [
    'enabled' => filter_var(env('LAB_MODULAR_MONOLITH_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MODULAR_MONOLITH_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_MODULAR_MONOLITH_TIMEOUT', 5),
];
