<?php

return [
    'enabled' => filter_var(env('LAB_SUBSCRIPTION_RENEWAL_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SUBSCRIPTION_RENEWAL_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_SUBSCRIPTION_RENEWAL_TIMEOUT', 5),
    'title' => 'Subscription Renewal & Dunning',
    'patterns' => 'State, Strategy, Idempotency, Scheduler',
    'invariant' => 'Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.',
    'database' => true,
];
