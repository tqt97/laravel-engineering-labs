<?php

return [
    'enabled' => filter_var(env('LAB_BET_SLIP_VALIDATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BET_SLIP_VALIDATION_MODE', 'safe'),
];
