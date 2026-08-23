<?php

return [
    'enabled' => filter_var(env('LAB_CONTENT_MODERATION_QUEUE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CONTENT_MODERATION_QUEUE_MODE', 'safe'),
];
