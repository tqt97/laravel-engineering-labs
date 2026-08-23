<?php

return [
    'enabled' => filter_var(env('LAB_SO_IA_CHI_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SO_IA_CHI_MODE', 'safe'),
];
