<?php

return [
    'enabled' => filter_var(env('LAB_WEBHOOK_KEY_ROTATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_WEBHOOK_KEY_ROTATION_MODE', 'safe'),
];
