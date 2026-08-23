<?php

return [
    'enabled' => filter_var(env('LAB_VIDEO_PROCESSING_PIPELINE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_VIDEO_PROCESSING_PIPELINE_MODE', 'safe'),
];
