<?php

return [
    'enabled' => filter_var(env('LAB_EXPORT_JOB_PLUS_SIGNED_LINK_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_EXPORT_JOB_PLUS_SIGNED_LINK_MODE', 'safe'),
];
