<?php

namespace App\Labs\ApiVersioning;

final class DeprecationPolicyExample
{
    /**
     * Phase Deprecation policy: Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function respond(array $context): array
    {
        if (!array_key_exists('api_version', $context)) {
            throw new \InvalidArgumentException('Missing required context: api_version');
        }

        return [
            'phase' => 'Deprecation policy',
            'accepted' => true,
            'evidence' => $context['api_version'],
        ];
    }
}
