<?php

return [
    'enabled' => filter_var(env('LAB_ADAPTIVE_BACKPRESSURE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ADAPTIVE_BACKPRESSURE_MODE', 'safe'),
];
