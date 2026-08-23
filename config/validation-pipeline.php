<?php

return [
    'enabled' => filter_var(env('LAB_VALIDATION_PIPELINE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_VALIDATION_PIPELINE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_VALIDATION_PIPELINE_TIMEOUT', 5),
    'title' => 'Data Validation nhiều bước',
    'patterns' => 'Chain of Responsibility, Specification',
    'invariant' => 'Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.',
    'database' => false,
];
