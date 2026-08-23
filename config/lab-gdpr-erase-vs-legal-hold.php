<?php

return [
    'enabled' => filter_var(env('LAB_GDPR_ERASE_VS_LEGAL_HOLD_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_GDPR_ERASE_VS_LEGAL_HOLD_MODE', 'safe'),
];
