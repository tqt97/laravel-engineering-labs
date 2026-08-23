<?php

return [
    'enabled' => filter_var(env('LAB_GIFT_CARD_BALANCE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_GIFT_CARD_BALANCE_MODE', 'safe'),
];
