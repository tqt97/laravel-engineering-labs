<?php

return [
    'enabled' => filter_var(env('LAB_IMAGE_PROCESSING_JOBS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_IMAGE_PROCESSING_JOBS_MODE', 'safe'),
];
