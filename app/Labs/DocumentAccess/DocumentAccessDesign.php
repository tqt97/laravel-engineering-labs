<?php

namespace App\Labs\DocumentAccess;

final class DocumentAccessDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'document-access',
            'phase' => 'role-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.';
    }
}
