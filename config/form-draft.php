<?php

return [
    'enabled' => filter_var(env('LAB_FORM_DRAFT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FORM_DRAFT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_FORM_DRAFT_TIMEOUT', 5),
    'title' => 'Autosave Form Draft & Optimistic Concurrency',
    'patterns' => 'Optimistic Lock, Version, Merge Policy',
    'invariant' => 'Update chỉ thành công khi version client dựa trên vẫn là version hiện tại.',
    'database' => true,
];
