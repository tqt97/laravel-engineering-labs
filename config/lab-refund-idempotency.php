<?php

return [
    'enabled' => filter_var(env('LAB_REFUND_IDEMPOTENCY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_REFUND_IDEMPOTENCY_MODE', 'safe'),
];
