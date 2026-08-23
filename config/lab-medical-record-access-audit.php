<?php

return [
    'enabled' => filter_var(env('LAB_MEDICAL_RECORD_ACCESS_AUDIT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MEDICAL_RECORD_ACCESS_AUDIT_MODE', 'safe'),
];
