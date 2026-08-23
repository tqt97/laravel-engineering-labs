<?php

namespace App\Labs\OutboundWebhook;

final class DirectCallExample
{
    /**
     * Phase Direct call: Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function deliver(array $context): array
    {
        if (!array_key_exists('delivery_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: delivery_id');
        }

        return [
            'phase' => 'Direct call',
            'accepted' => true,
            'evidence' => $context['delivery_id'],
        ];
    }
}
