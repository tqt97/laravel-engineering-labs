<?php

return [
    'enabled' => filter_var(env('LAB_SUBSCRIPTION_RENEWAL_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SUBSCRIPTION_RENEWAL_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SUBSCRIPTION_RENEWAL_TIMEOUT', 5),
];
