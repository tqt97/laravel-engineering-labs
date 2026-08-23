<?php

return [
    'enabled' => filter_var(env('LAB_STORE_CREDIT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_STORE_CREDIT_MODE', 'safe'),
];
