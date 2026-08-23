<?php

namespace App\Labs\ReportExport;

final class ReportExportDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'report-export',
            'phase' => 'csv-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.';
    }
}
