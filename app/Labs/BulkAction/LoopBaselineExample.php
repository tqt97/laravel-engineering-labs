<?php

namespace App\Labs\BulkAction;

final class LoopBaselineExample
{
    /**
     * Phase Loop baseline: Mỗi item có status độc lập; retry batch không được lặp side effect của item đã thành công.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function dispatch(array $context): array
    {
        if (!array_key_exists('batch_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: batch_id');
        }

        return [
            'phase' => 'Loop baseline',
            'accepted' => true,
            'evidence' => $context['batch_id'],
        ];
    }
}
