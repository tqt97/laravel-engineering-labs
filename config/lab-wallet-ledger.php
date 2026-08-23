<?php

return [
    'enabled' => filter_var(env('LAB_WALLET_LEDGER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_WALLET_LEDGER_MODE', 'safe'),
];
