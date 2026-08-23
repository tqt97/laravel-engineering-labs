<?php

return [
    'enabled' => filter_var(env('LAB_QUEUE_PRIORITY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_QUEUE_PRIORITY_MODE', 'safe'),
];
