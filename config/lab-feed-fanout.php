<?php

return [
    'enabled' => filter_var(env('LAB_FEED_FANOUT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_FEED_FANOUT_MODE', 'safe'),
];
