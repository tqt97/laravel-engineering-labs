<?php

return [
    'enabled' => filter_var(env('LAB_REPORT_EXPORT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_REPORT_EXPORT_DEMO_MODE', 'safe'),
    'timeout_seconds' => (int) env('LAB_REPORT_EXPORT_TIMEOUT', 5),
    'title' => 'Xuất báo cáo CSV / Excel / PDF',
    'patterns' => 'Strategy, Factory, Template Method',
    'invariant' => 'Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.',
    'database' => true,
];
