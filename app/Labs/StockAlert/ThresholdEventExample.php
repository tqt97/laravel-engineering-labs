<?php

namespace App\Labs\StockAlert;

final class ThresholdEventExample
{
    /**
     * Phase Threshold event: Một threshold crossing chỉ tạo một alert cho đến khi stock recovery rồi crossing lại.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function evaluate(array $context): array
    {
        if (!array_key_exists('stock', $context)) {
            throw new \InvalidArgumentException('Missing required context: stock');
        }

        return [
            'phase' => 'Threshold event',
            'accepted' => true,
            'evidence' => $context['stock'],
        ];
    }
}
