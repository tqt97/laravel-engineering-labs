<?php

return [
    'enabled' => filter_var(env('LAB_DISTRIBUTED_RATE_LIMIT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DISTRIBUTED_RATE_LIMIT_MODE', 'safe'),
];
