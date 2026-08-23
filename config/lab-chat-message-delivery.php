<?php

return [
    'enabled' => filter_var(env('LAB_CHAT_MESSAGE_DELIVERY_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CHAT_MESSAGE_DELIVERY_MODE', 'safe'),
];
