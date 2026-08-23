<?php

return [
    'enabled' => filter_var(env('LAB_FEDERATED_SEARCH_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FEDERATED_SEARCH_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_FEDERATED_SEARCH_TIMEOUT', 5),
];
