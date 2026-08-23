<?php

return [
    'enabled' => filter_var(env('LAB_APPOINTMENT_REMINDER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_APPOINTMENT_REMINDER_MODE', 'safe'),
];
