<?php

namespace App\Labs\SchedulerCoordination;

final class DistributedLeaseExample
{
    /**
     * Phase Distributed lease: Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.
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
            'phase' => 'Distributed lease',
            'accepted' => true,
            'evidence' => $context['lock_key'],
        ];
    }
}
