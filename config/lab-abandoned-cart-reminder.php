<?php

return [
    'enabled' => filter_var(env('LAB_ABANDONED_CART_REMINDER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ABANDONED_CART_REMINDER_MODE', 'safe'),
];
