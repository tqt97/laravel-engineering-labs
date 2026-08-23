<?php

return [
    'enabled' => filter_var(env('LAB_CIRCUIT_HALF_OPEN_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CIRCUIT_HALF_OPEN_MODE', 'safe'),
];
