<?php
return [
    'enabled' => filter_var(env('LAB_MARKETPLACE_EXECUTABLE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'provider_timeout_ms' => (int) env('LAB_MARKETPLACE_EXECUTABLE_PROVIDER_TIMEOUT_MS', 250),
    'reconcile_after_seconds' => (int) env('LAB_MARKETPLACE_EXECUTABLE_RECONCILE_AFTER_SECONDS', 5),
];
