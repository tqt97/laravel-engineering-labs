<?php

return [
    'enabled' => filter_var(env('LAB_GUEST_CART_USER_CART_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_GUEST_CART_USER_CART_MODE', 'safe'),
];
