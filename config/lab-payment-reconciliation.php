<?php

return [
    'enabled' => filter_var(env('LAB_PAYMENT_RECONCILIATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PAYMENT_RECONCILIATION_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_PAYMENT_RECONCILIATION_TTL_SECONDS', 3600),
];
