<?php

return [
    'enabled' => filter_var(env('LAB_MONEY_VALUE_OBJECT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MONEY_VALUE_OBJECT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_MONEY_VALUE_OBJECT_TIMEOUT', 5),
];
