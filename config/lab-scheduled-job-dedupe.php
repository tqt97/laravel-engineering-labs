<?php

return [
    'enabled' => filter_var(env('LAB_SCHEDULED_JOB_DEDUPE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SCHEDULED_JOB_DEDUPE_MODE', 'safe'),
];
