<?php

return [
    'enabled' => filter_var(env('LAB_DEADLOCK_REPRODUCTION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DEADLOCK_REPRODUCTION_MODE', 'safe'),
];
