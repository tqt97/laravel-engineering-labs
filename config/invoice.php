<?php

return [
    'enabled' => filter_var(env('LAB_INVOICE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_INVOICE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_INVOICE_TIMEOUT', 5),
    'title' => 'Generate Invoice',
    'patterns' => 'Builder, Strategy',
    'invariant' => 'Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.',
    'database' => true,
];
