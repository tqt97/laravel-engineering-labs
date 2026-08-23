<?php

namespace App\Labs\FederatedSearch;

final readonly class FederatedSearchDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface FederatedSearchPolicy
{
    public function decide(array $context): FederatedSearchDecision;
}

final class SafeFederatedSearchPolicy implements FederatedSearchPolicy
{
    public function decide(array $context): FederatedSearchDecision
    {
        if ($context === []) {
            return new FederatedSearchDecision(false, 'empty_context');
        }

        return new FederatedSearchDecision(true, 'ranking-strategy', [
            'pattern' => 'Composite, Strategy, Adapter',
            'feature' => 'federated-search',
        ]);
    }
}

final class FederatedSearchDesign
{
    public function __construct(private FederatedSearchPolicy $policy = new SafeFederatedSearchPolicy()) {}

    public function execute(array $input): FederatedSearchDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.';
    }
}
