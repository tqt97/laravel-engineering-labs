<?php

namespace App\Labs\Pagination;

final class OffsetBaselineExample
{
    /**
     * Phase Offset baseline: Pagination phải có ordering deterministic; cursor không được dựa trên cột không ổn định.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function paginate(array $context): array
    {
        if (!array_key_exists('cursor', $context)) {
            throw new \InvalidArgumentException('Missing required context: cursor');
        }

        return [
            'phase' => 'Offset baseline',
            'accepted' => true,
            'evidence' => $context['cursor'],
        ];
    }
}
