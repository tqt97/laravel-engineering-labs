<?php

return [
    'enabled' => filter_var(env('LAB_DOWNLOAD_ONE_TIME_TOKEN_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DOWNLOAD_ONE_TIME_TOKEN_MODE', 'safe'),
];
