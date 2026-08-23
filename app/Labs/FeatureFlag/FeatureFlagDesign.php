<?php

namespace App\Labs\FeatureFlag;

interface FeatureFlagRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultFeatureFlagRule implements FeatureFlagRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'evaluation-strategy';
        return $context;
    }
}

final class FeatureFlagDesign
{
    public function __construct(private FeatureFlagRule $rule = new DefaultFeatureFlagRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.';
    }
}
