<?php

return [
    'enabled' => filter_var(env('LAB_MAGIC_LINK_LOGIN_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MAGIC_LINK_LOGIN_MODE', 'safe'),
];
