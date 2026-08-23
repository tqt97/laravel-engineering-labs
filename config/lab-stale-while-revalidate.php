<?php

return [
    'enabled' => filter_var(env('LAB_STALE_WHILE_REVALIDATE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_STALE_WHILE_REVALIDATE_MODE', 'safe'),
];
