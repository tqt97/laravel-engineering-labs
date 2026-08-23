<?php

return [
    'enabled' => filter_var(env('LAB_MAINTENANCE_BANNER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MAINTENANCE_BANNER_MODE', 'safe'),
];
