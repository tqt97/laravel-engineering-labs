<?php

return [
    'enabled' => filter_var(env('LAB_SHIPMENT_STATUS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SHIPMENT_STATUS_MODE', 'safe'),
];
