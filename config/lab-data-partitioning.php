<?php

return [
    'enabled' => filter_var(env('LAB_DATA_PARTITIONING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DATA_PARTITIONING_MODE', 'safe'),
];
