<?php

return [
    'enabled' => filter_var(env('LAB_MONTHLY_CLOSING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MONTHLY_CLOSING_MODE', 'safe'),
];
