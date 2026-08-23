<?php

return [
    'enabled' => filter_var(env('LAB_CROSS_MODULE_TRANSACTION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CROSS_MODULE_TRANSACTION_MODE', 'safe'),
];
