<?php

return [
    'enabled' => filter_var(env('LAB_COMMENT_THREADING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_COMMENT_THREADING_MODE', 'safe'),
];
