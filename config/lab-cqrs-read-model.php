<?php

return [
    'enabled' => filter_var(env('LAB_CQRS_READ_MODEL_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CQRS_READ_MODEL_MODE', 'safe'),
];
