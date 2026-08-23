<?php

return [
    'enabled' => filter_var(env('LAB_RETURN_REFUND_WORKFLOW_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_RETURN_REFUND_WORKFLOW_MODE', 'safe'),
];
