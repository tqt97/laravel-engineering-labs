<?php

return [
    'enabled' => filter_var(env('LAB_DOCUMENT_ACCESS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DOCUMENT_ACCESS_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_DOCUMENT_ACCESS_TIMEOUT', 5),
    'title' => 'Phân quyền tài liệu',
    'patterns' => 'Policy, Specification, Chain of Responsibility',
    'invariant' => 'Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.',
    'database' => true,
];
