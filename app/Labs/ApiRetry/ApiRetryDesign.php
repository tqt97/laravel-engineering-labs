<?php

namespace App\Labs\ApiRetry;

final class ApiRetryDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'api-retry',
            'phase' => 'direct-client',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.';
    }
}
