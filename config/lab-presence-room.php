<?php

return [
    'enabled' => filter_var(env('LAB_PRESENCE_ROOM_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_PRESENCE_ROOM_MODE', 'safe'),
];
