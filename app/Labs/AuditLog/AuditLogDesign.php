<?php

namespace App\Labs\AuditLog;

final class AuditLogDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'audit-log',
            'phase' => 'inline-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.';
    }
}
