<?php

return [
    'enabled' => filter_var(env('LAB_REFERRAL_CODE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_REFERRAL_CODE_MODE', 'safe'),
];
