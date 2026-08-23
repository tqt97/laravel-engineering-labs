<?php

return [
    'enabled' => filter_var(env('LAB_BULKHEAD_ISOLATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BULKHEAD_ISOLATION_MODE', 'safe'),
];
