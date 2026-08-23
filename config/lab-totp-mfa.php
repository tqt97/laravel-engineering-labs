<?php

return [
    'enabled' => filter_var(env('LAB_TOTP_MFA_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TOTP_MFA_MODE', 'safe'),
];
