<?php

return [
    'enabled' => filter_var(env('LAB_POST_REVISION_HISTORY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_POST_REVISION_HISTORY_MODE', 'safe'),
];
