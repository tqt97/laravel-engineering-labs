<?php

namespace App\Labs\UniqueSlug;

final class ConflictRetryExample
{
    /**
     * Phase Conflict retry: Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function allocate(array $context): array
    {
        if (!array_key_exists('base_slug', $context)) {
            throw new \InvalidArgumentException('Missing required context: base_slug');
        }

        return [
            'phase' => 'Conflict retry',
            'accepted' => true,
            'evidence' => $context['base_slug'],
        ];
    }
}
