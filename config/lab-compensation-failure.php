<?php

return [
    'enabled' => filter_var(env('LAB_COMPENSATION_FAILURE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_COMPENSATION_FAILURE_MODE', 'safe'),
];
