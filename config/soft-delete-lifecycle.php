<?php

return [
    'enabled' => filter_var(env('LAB_SOFT_DELETE_LIFECYCLE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SOFT_DELETE_LIFECYCLE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SOFT_DELETE_LIFECYCLE_TIMEOUT', 5),
    'title' => 'Soft Delete, Restore & Retention',
    'patterns' => 'State, Policy, Database Constraint',
    'invariant' => 'Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.',
    'database' => true,
];
