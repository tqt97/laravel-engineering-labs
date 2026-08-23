<?php

return [
    'enabled' => filter_var(env('LAB_TENANT_SHARDING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TENANT_SHARDING_MODE', 'safe'),
];
