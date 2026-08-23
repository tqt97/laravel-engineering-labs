<?php

return [
    'enabled' => filter_var(env('LAB_TIMEZONE_BOOKING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TIMEZONE_BOOKING_DEMO_MODE', 'safe'),
    'ttl_seconds' => (int) env('LAB_TIMEZONE_BOOKING_TTL_SECONDS', 3600),
];
