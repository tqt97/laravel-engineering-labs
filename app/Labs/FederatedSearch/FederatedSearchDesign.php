<?php

namespace App\Labs\FederatedSearch;

interface FederatedSearchRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultFederatedSearchRule implements FederatedSearchRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'source-adapters';
        return $context;
    }
}

final class FederatedSearchDesign
{
    public function __construct(private FederatedSearchRule $rule = new DefaultFederatedSearchRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.';
    }
}
