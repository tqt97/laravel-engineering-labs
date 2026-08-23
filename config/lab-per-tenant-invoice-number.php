<?php

return [
    'enabled' => filter_var(env('LAB_PER_TENANT_INVOICE_NUMBER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PER_TENANT_INVOICE_NUMBER_MODE', 'safe'),
];
