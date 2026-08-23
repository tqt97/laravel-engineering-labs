<?php

return [
    'enabled' => (bool) env('LAB_USER_CSV_IMPORT_ENABLED', true),
    'demo_mode' => env('LAB_USER_CSV_IMPORT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_USER_CSV_IMPORT_TIMEOUT', 5),
    'title' => 'Import user từ CSV',
    'patterns' => 'Template Method, Strategy, Pipeline',
    'invariant' => 'Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.',
    'database' => true,
];
