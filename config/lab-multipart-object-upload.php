<?php

return [
    'enabled' => filter_var(env('LAB_MULTIPART_OBJECT_UPLOAD_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MULTIPART_OBJECT_UPLOAD_MODE', 'safe'),
];
