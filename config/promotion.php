<?php

return [
    'enabled' => (bool) env('LAB_PROMOTION_ENABLED', true),
    'demo_mode' => env('LAB_PROMOTION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PROMOTION_TIMEOUT', 5),
    'title' => 'Coupon / Promotion',
    'patterns' => 'Strategy, Specification, Chain of Responsibility',
    'invariant' => 'Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.',
    'database' => true,
];
