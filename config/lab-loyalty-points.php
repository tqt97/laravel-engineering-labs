<?php

return [
    'enabled' => filter_var(env('LAB_LOYALTY_POINTS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_LOYALTY_POINTS_MODE', 'safe'),
];
