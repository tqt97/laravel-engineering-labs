<?php

return [
    'slack' => [
        'webhook' => env('SLACK_WEBHOOK_URL'),
    ],

    'chatwork' => [
        'token' => env('CHATWORK_API_TOKEN'),
        'room_id' => env('CHATWORK_ROOM_ID'),
        'base_url' => env('CHATWORK_BASE_URL', 'https://api.chatwork.com/v2'),
    ],
];
