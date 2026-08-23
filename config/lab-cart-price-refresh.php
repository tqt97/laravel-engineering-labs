<?php

return [
    'enabled' => filter_var(env('LAB_CART_PRICE_REFRESH_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CART_PRICE_REFRESH_MODE', 'safe'),
];
