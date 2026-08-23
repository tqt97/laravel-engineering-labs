<?php

return [
    'enabled' => filter_var(env('LAB_TAMPER_EVIDENT_AUDIT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TAMPER_EVIDENT_AUDIT_MODE', 'safe'),
];
