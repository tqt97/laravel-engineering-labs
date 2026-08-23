<?php

return [
    'enabled' => filter_var(env('LAB_FEATURE_FLAG_LIFECYCLE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FEATURE_FLAG_LIFECYCLE_MODE', 'safe'),
];
