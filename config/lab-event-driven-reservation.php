<?php

return [
    'enabled' => filter_var(env('LAB_EVENT_DRIVEN_RESERVATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_EVENT_DRIVEN_RESERVATION_MODE', 'safe'),
];
