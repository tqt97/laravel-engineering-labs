<?php

namespace App\Labs\UserCsvImport;

final class UserCsvImportDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'user-csv-import',
            'phase' => 'csv-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.';
    }
}
