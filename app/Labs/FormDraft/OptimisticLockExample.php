<?php

namespace App\Labs\FormDraft;

final class OptimisticLockExample
{
    /**
     * Phase Optimistic lock: Update chỉ thành công khi version client dựa trên vẫn là version hiện tại.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function save(array $context): array
    {
        if (!array_key_exists('version', $context)) {
            throw new \InvalidArgumentException('Missing required context: version');
        }

        return [
            'phase' => 'Optimistic lock',
            'accepted' => true,
            'evidence' => $context['version'],
        ];
    }
}
