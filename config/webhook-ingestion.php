<?php

return [
    'enabled' => (bool) env('LAB_WEBHOOK_INGESTION_ENABLED', true),
    'demo_mode' => env('LAB_WEBHOOK_INGESTION_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_WEBHOOK_INGESTION_TIMEOUT', 5),
    'title' => 'Webhook Ingestion an toàn',
    'patterns' => 'Adapter, Inbox, Idempotency, Queue',
    'invariant' => 'Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.',
    'database' => true,
];
