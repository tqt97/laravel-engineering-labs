<?php

return [
    'enabled' => filter_var(env('LAB_GRADE_PUBLICATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_GRADE_PUBLICATION_MODE', 'safe'),
];
