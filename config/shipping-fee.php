<?php

return [
    'enabled' => (bool) env('LAB_SHIPPING_FEE_ENABLED', true),
    'demo_mode' => env('LAB_SHIPPING_FEE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SHIPPING_FEE_TIMEOUT', 5),
    'title' => 'Shipping Fee Calculator',
    'patterns' => 'Strategy, Factory, Selection Policy',
    'invariant' => 'Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.',
    'database' => false,
];
