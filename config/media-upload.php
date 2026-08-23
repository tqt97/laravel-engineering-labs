<?php

return [
    'enabled' => filter_var(env('LAB_MEDIA_UPLOAD_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MEDIA_UPLOAD_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_MEDIA_UPLOAD_TIMEOUT', 5),
];
