<?php

return [
    'enabled' => filter_var(env('LAB_SETTLEMENT_LEDGER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SETTLEMENT_LEDGER_MODE', 'safe'),
];
