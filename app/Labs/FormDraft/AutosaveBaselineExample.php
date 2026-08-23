<?php

namespace App\Labs\FormDraft;

final class AutosaveBaselineExample
{
    /**
     * Phase Autosave baseline: Update chỉ thành công khi version client dựa trên vẫn là version hiện tại.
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
            'phase' => 'Autosave baseline',
            'accepted' => true,
            'evidence' => $context['version'],
        ];
    }
}
