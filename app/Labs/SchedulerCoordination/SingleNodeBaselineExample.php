<?php

namespace App\Labs\SchedulerCoordination;

final class SingleNodeBaselineExample
{
    /**
     * Phase Single-node baseline: Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function acquire(array $context): array
    {
        if (!array_key_exists('lock_key', $context)) {
            throw new \InvalidArgumentException('Missing required context: lock_key');
        }

        return [
            'phase' => 'Single-node baseline',
            'accepted' => true,
            'evidence' => $context['lock_key'],
        ];
    }
}
