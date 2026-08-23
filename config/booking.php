<?php

return [
    'enabled' => filter_var(env('LAB_BOOKING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BOOKING_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_BOOKING_TIMEOUT', 5),
];
