<?php

namespace App\Labs\ApiVersioning;

final class V1BaselineExample
{
    /**
     * Phase V1 baseline: Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.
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
            'phase' => 'V1 baseline',
            'accepted' => true,
            'evidence' => $context['api_version'],
        ];
    }
}
