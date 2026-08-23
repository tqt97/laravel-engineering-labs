<?php

return [
    'enabled' => filter_var(env('LAB_LOCK_TIMEOUT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_LOCK_TIMEOUT_MODE', 'safe'),
];
