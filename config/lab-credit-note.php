<?php

return [
    'enabled' => filter_var(env('LAB_CREDIT_NOTE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CREDIT_NOTE_MODE', 'safe'),
];
