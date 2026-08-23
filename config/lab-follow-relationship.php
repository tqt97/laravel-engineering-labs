<?php

return [
    'enabled' => filter_var(env('LAB_FOLLOW_RELATIONSHIP_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FOLLOW_RELATIONSHIP_MODE', 'safe'),
];
