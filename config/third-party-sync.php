<?php

return [
    'enabled' => filter_var(env('LAB_THIRD_PARTY_SYNC_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_THIRD_PARTY_SYNC_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_THIRD_PARTY_SYNC_TIMEOUT', 5),
    'title' => 'Đồng bộ dữ liệu API bên thứ ba',
    'patterns' => 'Adapter, Mapper, Anti-Corruption Layer',
    'invariant' => 'Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.',
    'database' => true,
];
