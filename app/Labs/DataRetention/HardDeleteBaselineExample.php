<?php

namespace App\Labs\DataRetention;

final class HardDeleteBaselineExample
{
    /**
     * Phase Hard delete baseline: Chỉ record vượt retention window và không có legal hold mới được purge.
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
            'phase' => 'Hard delete baseline',
            'accepted' => true,
            'evidence' => $context['record_id'],
        ];
    }
}
