<?php

return [
    'enabled' => (bool) env('LAB_INVOICE_ENABLED', true),
    'demo_mode' => env('LAB_INVOICE_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_INVOICE_TIMEOUT', 5),
    'title' => 'Generate Invoice',
    'patterns' => 'Builder, Strategy',
    'invariant' => 'Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.',
    'database' => true,
];
