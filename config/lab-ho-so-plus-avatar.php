<?php

return [
    'enabled' => filter_var(env('LAB_HO_SO_PLUS_AVATAR_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_HO_SO_PLUS_AVATAR_MODE', 'safe'),
];
