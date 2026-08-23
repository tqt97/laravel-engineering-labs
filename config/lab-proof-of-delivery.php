<?php

return [
    'enabled' => filter_var(env('LAB_PROOF_OF_DELIVERY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PROOF_OF_DELIVERY_MODE', 'safe'),
];
