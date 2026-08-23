<?php

return [
    'enabled' => filter_var(env('LAB_LEASE_PLUS_FENCING_TOKEN_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_LEASE_PLUS_FENCING_TOKEN_MODE', 'safe'),
];
