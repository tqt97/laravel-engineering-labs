<?php

return [
    'enabled' => filter_var(env('LAB_PLAN_CHANGE_PRORATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PLAN_CHANGE_PRORATION_MODE', 'safe'),
];
