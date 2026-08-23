<?php

return [
    'enabled' => filter_var(env('LAB_SHOPPING_CART_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SHOPPING_CART_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SHOPPING_CART_TIMEOUT', 5),
    'title' => 'Giỏ hàng',
    'patterns' => 'Strategy, State, Pricing Rules',
    'invariant' => 'Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.',
    'database' => true,
];
