<?php

return [
    'enabled' => filter_var(env('LAB_MULTI_TENANT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MULTI_TENANT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_MULTI_TENANT_TIMEOUT', 5),
    'title' => 'Multi-tenant Data Isolation',
    'patterns' => 'Scope, Policy, Composite Constraint',
    'invariant' => 'Mọi business row thuộc đúng một tenant và business unique key phải scoped theo tenant.',
    'database' => true,
];
