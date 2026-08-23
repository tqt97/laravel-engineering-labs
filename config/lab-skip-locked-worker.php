<?php

return [
    'enabled' => filter_var(env('LAB_SKIP_LOCKED_WORKER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SKIP_LOCKED_WORKER_MODE', 'safe'),
];
