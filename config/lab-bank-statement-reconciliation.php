<?php

return [
    'enabled' => filter_var(env('LAB_BANK_STATEMENT_RECONCILIATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BANK_STATEMENT_RECONCILIATION_MODE', 'safe'),
];
