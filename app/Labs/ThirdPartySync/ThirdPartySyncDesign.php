<?php

namespace App\Labs\ThirdPartySync;

final class ThirdPartySyncDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'third-party-sync',
            'phase' => 'raw-api',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.';
    }
}
