<?php

return [
    'enabled' => filter_var(env('LAB_ORDER_SPLIT_FULFILLMENT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ORDER_SPLIT_FULFILLMENT_MODE', 'safe'),
];
