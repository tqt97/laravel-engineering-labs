<?php

return [
    'enabled' => (bool) env('LAB_EMAIL_VERIFICATION_ENABLED', true),
    'demo_mode' => env('LAB_EMAIL_VERIFICATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_EMAIL_VERIFICATION_TIMEOUT', 5),
    'title' => 'Email Verification Token Lifecycle',
    'patterns' => 'State, Token Policy, Rate Limit',
    'invariant' => 'Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.',
    'database' => true,
];
