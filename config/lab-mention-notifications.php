<?php

return [
    'enabled' => filter_var(env('LAB_MENTION_NOTIFICATIONS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MENTION_NOTIFICATIONS_MODE', 'safe'),
];
