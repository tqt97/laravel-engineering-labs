<?php

namespace App\Labs\MoneyValueObject;

final class RoundingPolicyExample
{
    /**
     * Phase Rounding Policy: Tiền luôn có currency rõ ràng và được lưu/tính bằng integer minor units; phép cộng khác currency phải bị từ chối.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function calculate(array $context): array
    {
        if (!array_key_exists('amount_minor', $context)) {
            throw new \InvalidArgumentException('Missing required context: amount_minor');
        }

        return [
            'phase' => 'Rounding Policy',
            'accepted' => true,
            'evidence' => $context['amount_minor'],
        ];
    }
}
