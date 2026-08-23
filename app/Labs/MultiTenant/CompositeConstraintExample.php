<?php

namespace App\Labs\MultiTenant;

final class CompositeConstraintExample
{
    /**
     * Phase Composite constraint: Mọi business row thuộc đúng một tenant và business unique key phải scoped theo tenant.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function scope(array $context): array
    {
        if (!array_key_exists('tenant_id', $context)) {
            throw new \InvalidArgumentException('Missing required context: tenant_id');
        }

        return [
            'phase' => 'Composite constraint',
            'accepted' => true,
            'evidence' => $context['tenant_id'],
        ];
    }
}
