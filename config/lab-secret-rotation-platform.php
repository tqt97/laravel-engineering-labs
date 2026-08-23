<?php

return [
    'enabled' => filter_var(env('LAB_SECRET_ROTATION_PLATFORM_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SECRET_ROTATION_PLATFORM_MODE', 'safe'),
];
