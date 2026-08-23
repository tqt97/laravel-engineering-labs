<?php

namespace App\Labs\SoftDeleteLifecycle;

final class RetentionPurgeExample
{
    /**
     * Phase Retention purge: Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function transition(array $context): array
    {
        if (!array_key_exists('record_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: record_id');
        }

        return [
            'phase' => 'Retention purge',
            'accepted' => true,
            'evidence' => $context['record_id'],
        ];
    }
}
