<?php

namespace App\Labs\PlanRateLimit;

final class PlanRateLimitDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'plan-rate-limit',
            'phase' => 'fixed-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.';
    }
}
