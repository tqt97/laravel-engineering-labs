<?php

return [
    'enabled' => filter_var(env('LAB_COMMENT_MODERATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_COMMENT_MODERATION_MODE', 'safe'),
];
