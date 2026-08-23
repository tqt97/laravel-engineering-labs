<?php

namespace App\Labs\Invoice;

final class InvoiceDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'invoice',
            'phase' => 'array-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.';
    }
}
