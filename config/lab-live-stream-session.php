<?php

return [
    'enabled' => filter_var(env('LAB_LIVE_STREAM_SESSION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_LIVE_STREAM_SESSION_MODE', 'safe'),
];
