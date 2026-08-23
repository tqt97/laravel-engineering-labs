<?php

return [
    'enabled' => filter_var(env('LAB_SECRET_PII_ENCRYPTION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SECRET_PII_ENCRYPTION_MODE', 'safe'),
];
