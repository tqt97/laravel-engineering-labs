<?php

return [
    'enabled' => filter_var(env('LAB_DRAFT_PUBLISH_BAI_VIET_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_DRAFT_PUBLISH_BAI_VIET_MODE', 'safe'),
];
