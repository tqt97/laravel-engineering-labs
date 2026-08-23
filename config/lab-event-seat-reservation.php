<?php

return [
    'enabled' => filter_var(env('LAB_EVENT_SEAT_RESERVATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_EVENT_SEAT_RESERVATION_MODE', 'safe'),
];
