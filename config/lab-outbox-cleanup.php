<?php

return [
    'enabled' => filter_var(env('LAB_OUTBOX_CLEANUP_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_OUTBOX_CLEANUP_MODE', 'safe'),
];
