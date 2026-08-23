<?php

return [
    'enabled' => filter_var(env('LAB_SCHEDULED_PUBLISH_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SCHEDULED_PUBLISH_MODE', 'safe'),
];
