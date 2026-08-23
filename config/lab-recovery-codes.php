<?php

return [
    'enabled' => filter_var(env('LAB_RECOVERY_CODES_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_RECOVERY_CODES_MODE', 'safe'),
];
