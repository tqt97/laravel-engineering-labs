<?php

return [
    'enabled' => filter_var(env('LAB_ODDS_SNAPSHOT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_ODDS_SNAPSHOT_MODE', 'safe'),
];
