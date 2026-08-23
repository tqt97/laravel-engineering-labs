<?php

return [
    'enabled' => filter_var(env('LAB_ESCROW_RELEASE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ESCROW_RELEASE_MODE', 'safe'),
];
