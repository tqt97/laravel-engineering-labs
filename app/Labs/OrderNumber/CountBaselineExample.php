<?php

namespace App\Labs\OrderNumber;

final class CountBaselineExample
{
    /**
     * Phase Count baseline: Sequence allocation phải atomic; format hiển thị không được quyết định uniqueness.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function next(array $context): array
    {
        if (!array_key_exists('sequence_key', $context)) {
            throw new \InvalidArgumentException('Missing required context: sequence_key');
        }

        return [
            'phase' => 'Count baseline',
            'accepted' => true,
            'evidence' => $context['sequence_key'],
        ];
    }
}
