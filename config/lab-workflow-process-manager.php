<?php

return [
    'enabled' => filter_var(env('LAB_WORKFLOW_PROCESS_MANAGER_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_WORKFLOW_PROCESS_MANAGER_MODE', 'safe'),
];
