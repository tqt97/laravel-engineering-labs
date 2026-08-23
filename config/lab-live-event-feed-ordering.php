<?php

return [
    'enabled' => filter_var(env('LAB_LIVE_EVENT_FEED_ORDERING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_LIVE_EVENT_FEED_ORDERING_MODE', 'safe'),
];
