<?php

return [
    'enabled' => filter_var(env('LAB_TRACE_PROPAGATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_TRACE_PROPAGATION_MODE', 'safe'),
];
