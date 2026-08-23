<?php

return [
    'enabled' => filter_var(env('LAB_ORDER_WORKFLOW_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ORDER_WORKFLOW_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_ORDER_WORKFLOW_TIMEOUT', 5),
];
