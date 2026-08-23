<?php

return [
    'enabled' => filter_var(env('LAB_WAREHOUSE_ALLOCATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_WAREHOUSE_ALLOCATION_MODE', 'safe'),
];
