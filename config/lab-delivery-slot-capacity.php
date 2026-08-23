<?php

return [
    'enabled' => filter_var(env('LAB_DELIVERY_SLOT_CAPACITY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DELIVERY_SLOT_CAPACITY_MODE', 'safe'),
];
