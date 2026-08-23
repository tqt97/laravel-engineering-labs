<?php

namespace App\Labs\Promotion;

final class PromotionDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'promotion',
            'phase' => 'coupon-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.';
    }
}
