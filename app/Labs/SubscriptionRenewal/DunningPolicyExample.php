<?php

namespace App\Labs\SubscriptionRenewal;

final class DunningPolicyExample
{
    /**
     * Phase Dunning policy: Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function renew(array $context): array
    {
        if (!array_key_exists('period_key', $context)) {
            throw new \InvalidArgumentException('Missing required context: period_key');
        }

        return [
            'phase' => 'Dunning policy',
            'accepted' => true,
            'evidence' => $context['period_key'],
        ];
    }
}
