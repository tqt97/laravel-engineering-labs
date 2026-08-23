<?php

return [
    'enabled' => filter_var(env('LAB_FLASH_SALE_STOCK_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FLASH_SALE_STOCK_MODE', 'safe'),
];
