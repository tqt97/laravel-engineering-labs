<?php

namespace App\Labs\FederatedSearch;

final class FederatedSearchDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'federated-search',
            'phase' => 'single-source',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.';
    }
}
