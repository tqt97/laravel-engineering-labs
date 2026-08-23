<?php

return [
    'enabled' => (bool) env('LAB_CHECKOUT_ENABLED', true),
    'demo_mode' => env('LAB_CHECKOUT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_CHECKOUT_TIMEOUT', 5),
    'title' => 'Shopping Cart Checkout',
    'patterns' => 'Facade/Application Service, Strategy',
    'invariant' => 'Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.',
    'database' => true,
];
