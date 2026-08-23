<?php

namespace App\Labs\ZeroDowntimeMigration;

final class BlockingChangeExample
{
    /**
     * Phase Blocking change: Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function migrate(array $context): array
    {
        if (!array_key_exists('record_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: record_id');
        }

        return [
            'phase' => 'Blocking change',
            'accepted' => true,
            'evidence' => $context['record_id'],
        ];
    }
}
