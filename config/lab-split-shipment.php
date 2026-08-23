<?php

return [
    'enabled' => filter_var(env('LAB_SPLIT_SHIPMENT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SPLIT_SHIPMENT_MODE', 'safe'),
];
