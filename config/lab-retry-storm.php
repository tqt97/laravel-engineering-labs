<?php

return [
    'enabled' => filter_var(env('LAB_RETRY_STORM_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_RETRY_STORM_MODE', 'safe'),
];
