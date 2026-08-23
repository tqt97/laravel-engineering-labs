<?php

return [
    'enabled' => filter_var(env('LAB_MULTI_TENANT_NOISY_NEIGHBOR_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MULTI_TENANT_NOISY_NEIGHBOR_MODE', 'safe'),
];
