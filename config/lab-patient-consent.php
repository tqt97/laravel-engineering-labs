<?php

return [
    'enabled' => filter_var(env('LAB_PATIENT_CONSENT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PATIENT_CONSENT_MODE', 'safe'),
];
