<?php

return [
    'enabled' => filter_var(env('LAB_EMAIL_VERIFICATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_EMAIL_VERIFICATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_EMAIL_VERIFICATION_TIMEOUT', 5),
];
