<?php

return [
    'enabled' => filter_var(env('LAB_USER_LOCALE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_USER_LOCALE_MODE', 'safe'),
];
