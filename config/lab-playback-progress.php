<?php

return [
    'enabled' => filter_var(env('LAB_PLAYBACK_PROGRESS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PLAYBACK_PROGRESS_MODE', 'safe'),
];
