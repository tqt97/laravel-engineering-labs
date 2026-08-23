<?php

return [
    'enabled' => filter_var(env('LAB_PRODUCT_VARIANT_STOCK_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PRODUCT_VARIANT_STOCK_MODE', 'safe'),
];
