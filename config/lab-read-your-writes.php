<?php

return [
    'enabled' => filter_var(env('LAB_READ_YOUR_WRITES_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_READ_YOUR_WRITES_MODE', 'safe'),
];
