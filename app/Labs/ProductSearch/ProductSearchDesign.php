<?php

namespace App\Labs\ProductSearch;

final class ProductSearchDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'product-search',
            'phase' => 'query-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.';
    }
}
