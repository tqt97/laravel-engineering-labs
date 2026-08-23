<?php

return [
    'enabled' => filter_var(env('LAB_SCHEDULED_PUBLISHING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_SCHEDULED_PUBLISHING_MODE', 'safe'),
];
