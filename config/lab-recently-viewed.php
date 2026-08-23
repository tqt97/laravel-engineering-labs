<?php

return [
    'enabled' => filter_var(env('LAB_RECENTLY_VIEWED_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_RECENTLY_VIEWED_MODE', 'safe'),
];
