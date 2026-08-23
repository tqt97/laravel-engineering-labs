<?php

namespace App\Labs\WebhookIngestion;

final class EndpointBaselineExample
{
    /**
     * Phase Endpoint baseline: Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function ingest(array $context): array
    {
        if (!array_key_exists('event_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: event_id');
        }

        return [
            'phase' => 'Endpoint baseline',
            'accepted' => true,
            'evidence' => $context['event_id'],
        ];
    }
}
