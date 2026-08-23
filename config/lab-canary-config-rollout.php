<?php

return [
    'enabled' => filter_var(env('LAB_CANARY_CONFIG_ROLLOUT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CANARY_CONFIG_ROLLOUT_MODE', 'safe'),
];
