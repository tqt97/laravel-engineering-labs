<?php

return [
    'enabled' => filter_var(env('LAB_FILE_DEDUPLICATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FILE_DEDUPLICATION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_FILE_DEDUPLICATION_TIMEOUT', 5),
    'title' => 'File Deduplication & Content Addressing',
    'patterns' => 'Value Object, Repository, Reference Counting',
    'invariant' => 'Một content hash đại diện một blob vật lý; xóa reference cuối mới được xóa blob.',
    'database' => true,
];
