<?php

return [
    'enabled' => filter_var(env('LAB_CONTENT_REPORT_MODERATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CONTENT_REPORT_MODERATION_MODE', 'safe'),
];
