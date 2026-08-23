<?php

return [
    'enabled' => filter_var(env('LAB_ORDER_NUMBER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ORDER_NUMBER_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_ORDER_NUMBER_TIMEOUT', 5),
    'title' => 'Sinh mã đơn hàng an toàn',
    'patterns' => 'Sequence, Database Lock, Formatting Strategy',
    'invariant' => 'Sequence allocation phải atomic; format hiển thị không được quyết định uniqueness.',
    'database' => true,
];
