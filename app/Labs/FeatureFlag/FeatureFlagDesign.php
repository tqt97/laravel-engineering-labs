<?php

namespace App\Labs\FeatureFlag;

final class FeatureFlagDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'feature-flag',
            'phase' => 'boolean-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.';
    }
}
