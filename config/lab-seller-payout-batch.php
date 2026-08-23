<?php

return [
    'enabled' => filter_var(env('LAB_SELLER_PAYOUT_BATCH_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SELLER_PAYOUT_BATCH_MODE', 'safe'),
];
