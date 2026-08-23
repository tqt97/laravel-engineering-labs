<?php

return [
    'enabled' => filter_var(env('LAB_PASSWORD_OTP_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PASSWORD_OTP_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PASSWORD_OTP_TIMEOUT', 5),
];
