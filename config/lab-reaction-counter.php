<?php

return [
    'enabled' => filter_var(env('LAB_REACTION_COUNTER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_REACTION_COUNTER_MODE', 'safe'),
];
