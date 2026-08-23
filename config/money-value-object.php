<?php

return [
    'enabled' => filter_var(env('LAB_MONEY_VALUE_OBJECT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MONEY_VALUE_OBJECT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_MONEY_VALUE_OBJECT_TIMEOUT', 5),
    'title' => 'Money & Rounding an toàn',
    'patterns' => 'Value Object, Strategy, Policy',
    'invariant' => 'Tiền luôn có currency rõ ràng và được lưu/tính bằng integer minor units; phép cộng khác currency phải bị từ chối.',
    'database' => false,
];
