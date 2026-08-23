<?php

return [
    'enabled' => filter_var(env('LAB_DOCTOR_SLOT_BOOKING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DOCTOR_SLOT_BOOKING_MODE', 'safe'),
];
