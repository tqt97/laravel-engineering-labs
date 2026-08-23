<?php

return [
    'enabled' => filter_var(env('LAB_COLLABORATIVE_EDIT_CONFLICT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_COLLABORATIVE_EDIT_CONFLICT_MODE', 'safe'),
];
