<?php

return [
    'enabled' => filter_var(env('LAB_PRODUCT_PRICE_HISTORY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PRODUCT_PRICE_HISTORY_MODE', 'safe'),
];
