<?php

return [
    'enabled' => filter_var(env('LAB_VIRUS_SCAN_QUARANTINE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_VIRUS_SCAN_QUARANTINE_MODE', 'safe'),
];
