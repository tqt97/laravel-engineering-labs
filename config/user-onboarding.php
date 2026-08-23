<?php

return [
    'enabled' => (bool) env('LAB_USER_ONBOARDING_ENABLED', true),
    'demo_mode' => env('LAB_USER_ONBOARDING_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_USER_ONBOARDING_TIMEOUT', 5),
    'title' => 'User Onboarding nhiều bước',
    'patterns' => 'State, Chain of Responsibility',
    'invariant' => 'Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.',
    'database' => true,
];
