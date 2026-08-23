<?php

return [
    'enabled' => filter_var(env('LAB_QUIZ_ATTEMPT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_QUIZ_ATTEMPT_MODE', 'safe'),
];
