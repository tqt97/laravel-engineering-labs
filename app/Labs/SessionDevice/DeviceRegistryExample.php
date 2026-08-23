<?php

namespace App\Labs\SessionDevice;

final class DeviceRegistryExample
{
    /**
     * Phase Device registry: Revoke session phải có scope user/device rõ và không vô tình logout session hiện tại khi policy không yêu cầu.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function revoke(array $context): array
    {
        if (!array_key_exists('session_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: session_id');
        }

        return [
            'phase' => 'Device registry',
            'accepted' => true,
            'evidence' => $context['session_id'],
        ];
    }
}
