<?php

return [
    'enabled' => filter_var(env('LAB_FORM_DRAFT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FORM_DRAFT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_FORM_DRAFT_TIMEOUT', 5),
];
