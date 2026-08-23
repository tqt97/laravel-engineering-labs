<?php

return [
    'enabled' => filter_var(env('LAB_PASSWORD_OTP_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PASSWORD_OTP_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PASSWORD_OTP_TIMEOUT', 5),
    'title' => 'Password Reset / OTP',
    'patterns' => 'Strategy, State, Rate Limit',
    'invariant' => 'OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.',
    'database' => true,
];
