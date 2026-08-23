<?php

return [
    'enabled' => filter_var(env('LAB_COURSE_ENROLLMENT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_COURSE_ENROLLMENT_MODE', 'safe'),
];
