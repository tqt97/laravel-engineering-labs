<?php

return [
    'enabled' => filter_var(env('LAB_ANTI_CORRUPTION_LAYER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ANTI_CORRUPTION_LAYER_MODE', 'safe'),
];
