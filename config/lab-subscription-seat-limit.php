<?php

return [
    'enabled' => filter_var(env('LAB_SUBSCRIPTION_SEAT_LIMIT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SUBSCRIPTION_SEAT_LIMIT_MODE', 'safe'),
];
