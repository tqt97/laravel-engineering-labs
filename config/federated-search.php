<?php

return [
    'enabled' => (bool) env('LAB_FEDERATED_SEARCH_ENABLED', true),
    'demo_mode' => env('LAB_FEDERATED_SEARCH_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_FEDERATED_SEARCH_TIMEOUT', 5),
    'title' => 'Search nhiều nguồn',
    'patterns' => 'Composite, Strategy, Adapter',
    'invariant' => 'Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.',
    'database' => false,
];
