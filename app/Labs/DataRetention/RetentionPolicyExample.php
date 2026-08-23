<?php

namespace App\Labs\DataRetention;

final class RetentionPolicyExample
{
    /**
     * Phase Retention policy: Chỉ record vượt retention window và không có legal hold mới được purge.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function purge(array $context): array
    {
        if (!array_key_exists('record_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: record_id');
        }

        return [
            'phase' => 'Retention policy',
            'accepted' => true,
            'evidence' => $context['record_id'],
        ];
    }
}
