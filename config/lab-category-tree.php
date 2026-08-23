<?php

return [
    'enabled' => filter_var(env('LAB_CATEGORY_TREE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CATEGORY_TREE_MODE', 'safe'),
];
