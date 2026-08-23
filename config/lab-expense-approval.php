<?php

return [
    'enabled' => filter_var(env('LAB_EXPENSE_APPROVAL_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_EXPENSE_APPROVAL_MODE', 'safe'),
];
