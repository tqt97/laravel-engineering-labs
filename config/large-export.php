<?php

return [
    'enabled' => filter_var(env('LAB_LARGE_EXPORT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_LARGE_EXPORT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_LARGE_EXPORT_TIMEOUT', 5),
    'title' => 'Export dữ liệu dung lượng lớn',
    'patterns' => 'Iterator/Generator, Chunking, Queue',
    'invariant' => 'Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.',
    'database' => true,
];
