<?php

return [
    'enabled' => filter_var(env('LAB_USAGE_METERING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_USAGE_METERING_MODE', 'safe'),
];
