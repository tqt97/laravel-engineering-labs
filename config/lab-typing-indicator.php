<?php

return [
    'enabled' => filter_var(env('LAB_TYPING_INDICATOR_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TYPING_INDICATOR_MODE', 'safe'),
];
