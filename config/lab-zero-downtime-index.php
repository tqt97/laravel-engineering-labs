<?php

return [
    'enabled' => filter_var(env('LAB_ZERO_DOWNTIME_INDEX_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ZERO_DOWNTIME_INDEX_MODE', 'safe'),
];
