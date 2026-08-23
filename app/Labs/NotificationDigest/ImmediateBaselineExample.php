<?php

namespace App\Labs\NotificationDigest;

final class ImmediateBaselineExample
{
    /**
     * Phase Immediate baseline: Một item thuộc tối đa một digest delivery cho cùng policy/window.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function collect(array $context): array
    {
        if (!array_key_exists('notification_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: notification_id');
        }

        return [
            'phase' => 'Immediate baseline',
            'accepted' => true,
            'evidence' => $context['notification_id'],
        ];
    }
}
