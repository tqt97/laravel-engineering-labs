<?php

return [
    'enabled' => filter_var(env('LAB_USER_ONBOARDING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_USER_ONBOARDING_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_USER_ONBOARDING_TIMEOUT', 5),
];
