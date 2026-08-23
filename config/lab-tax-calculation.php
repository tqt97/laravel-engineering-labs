<?php

return [
    'enabled' => filter_var(env('LAB_TAX_CALCULATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TAX_CALCULATION_MODE', 'safe'),
];
