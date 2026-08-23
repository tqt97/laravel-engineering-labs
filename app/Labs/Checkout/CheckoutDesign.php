<?php

namespace App\Labs\Checkout;

final class CheckoutDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'checkout',
            'phase' => 'controller-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.';
    }
}
