<?php

return [
    'enabled' => filter_var(env('LAB_UUIDV7_SNOWFLAKE_IDS_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_UUIDV7_SNOWFLAKE_IDS_MODE', 'safe'),
];
