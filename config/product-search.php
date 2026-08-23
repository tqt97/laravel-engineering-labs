<?php

return [
    'enabled' => filter_var(env('LAB_PRODUCT_SEARCH_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PRODUCT_SEARCH_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_PRODUCT_SEARCH_TIMEOUT', 5),
    'title' => 'Search + Filter sản phẩm',
    'patterns' => 'Specification, Builder',
    'invariant' => 'Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.',
    'database' => true,
];
