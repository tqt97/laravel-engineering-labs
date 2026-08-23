<?php

return [
    'enabled' => filter_var(env('LAB_SLO_ERROR_BUDGET_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SLO_ERROR_BUDGET_MODE', 'safe'),
];
