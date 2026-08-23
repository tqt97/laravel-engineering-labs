<?php

return [
    'enabled' => filter_var(env('LAB_API_TOKEN_SCOPES_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_API_TOKEN_SCOPES_MODE', 'safe'),
];
