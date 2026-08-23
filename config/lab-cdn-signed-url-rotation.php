<?php

return [
    'enabled' => filter_var(env('LAB_CDN_SIGNED_URL_ROTATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CDN_SIGNED_URL_ROTATION_MODE', 'safe'),
];
