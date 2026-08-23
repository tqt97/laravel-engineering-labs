<?php

namespace App\Labs\FileDeduplication;

final class ContentAddressedStorageExample
{
    /**
     * Phase Content-addressed storage: Một content hash đại diện một blob vật lý; xóa reference cuối mới được xóa blob.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function store(array $context): array
    {
        if (!array_key_exists('sha256', $context)) {
            throw new \InvalidArgumentException('Missing required context: sha256');
        }

        return [
            'phase' => 'Content-addressed storage',
            'accepted' => true,
            'evidence' => $context['sha256'],
        ];
    }
}
