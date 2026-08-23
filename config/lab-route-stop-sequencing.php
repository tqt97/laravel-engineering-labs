<?php

return [
    'enabled' => filter_var(env('LAB_ROUTE_STOP_SEQUENCING_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ROUTE_STOP_SEQUENCING_MODE', 'safe'),
];
