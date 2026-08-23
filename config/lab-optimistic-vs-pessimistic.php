<?php

return [
    'enabled' => filter_var(env('LAB_OPTIMISTIC_VS_PESSIMISTIC_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_OPTIMISTIC_VS_PESSIMISTIC_MODE', 'safe'),
];
