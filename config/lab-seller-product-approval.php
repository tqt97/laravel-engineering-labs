<?php

return [
    'enabled' => filter_var(env('LAB_SELLER_PRODUCT_APPROVAL_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SELLER_PRODUCT_APPROVAL_MODE', 'safe'),
];
