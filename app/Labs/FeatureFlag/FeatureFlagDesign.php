<?php

namespace App\Labs\FeatureFlag;

final readonly class FeatureFlagDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface FeatureFlagPolicy
{
    public function decide(array $context): FeatureFlagDecision;
}

final class SafeFeatureFlagPolicy implements FeatureFlagPolicy
{
    public function decide(array $context): FeatureFlagDecision
    {
        if ($context === []) {
            return new FeatureFlagDecision(false, 'empty_context');
        }

        return new FeatureFlagDecision(true, 'percentage-rollout', [
            'pattern' => 'Strategy, Specification',
            'feature' => 'feature-flag',
        ]);
    }
}

final class FeatureFlagDesign
{
    public function __construct(private FeatureFlagPolicy $policy = new SafeFeatureFlagPolicy()) {}

    public function execute(array $input): FeatureFlagDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.';
    }
}
