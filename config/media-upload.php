<?php

return [
    'enabled' => filter_var(env('LAB_MEDIA_UPLOAD_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MEDIA_UPLOAD_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_MEDIA_UPLOAD_TIMEOUT', 5),
    'title' => 'Upload & xử lý ảnh / file',
    'patterns' => 'Strategy, Pipeline, Adapter',
    'invariant' => 'File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.',
    'database' => true,
];
