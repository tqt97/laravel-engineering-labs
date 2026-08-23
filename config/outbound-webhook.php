<?php

return [
    'enabled' => filter_var(env('LAB_OUTBOUND_WEBHOOK_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_OUTBOUND_WEBHOOK_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_OUTBOUND_WEBHOOK_TIMEOUT', 5),
    'title' => 'Outbound Webhook Delivery',
    'patterns' => 'Outbox, Signature, Retry, Circuit Breaker',
    'invariant' => 'Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.',
    'database' => true,
];
