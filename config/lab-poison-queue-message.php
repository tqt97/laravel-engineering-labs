<?php

return [
    'enabled' => filter_var(env('LAB_POISON_QUEUE_MESSAGE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_POISON_QUEUE_MESSAGE_MODE', 'safe'),
];
