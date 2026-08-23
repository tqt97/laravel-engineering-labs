<?php

return [
    'enabled' => filter_var(env('LAB_APPOINTMENT_CONFLICT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_APPOINTMENT_CONFLICT_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_APPOINTMENT_CONFLICT_TTL_SECONDS', 3600),
];
