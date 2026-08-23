<?php

namespace App\Labs\PlanRateLimit;

final readonly class PlanRateLimitDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface PlanRateLimitPolicy
{
    public function decide(array $context): PlanRateLimitDecision;
}

final class SafePlanRateLimitPolicy implements PlanRateLimitPolicy
{
    public function decide(array $context): PlanRateLimitDecision
    {
        if ($context === []) {
            return new PlanRateLimitDecision(false, 'empty_context');
        }

        return new PlanRateLimitDecision(true, 'distributed-limit', [
            'pattern' => 'Strategy, Policy',
            'feature' => 'plan-rate-limit',
        ]);
    }
}

final class PlanRateLimitDesign
{
    public function __construct(private PlanRateLimitPolicy $policy = new SafePlanRateLimitPolicy()) {}

    public function execute(array $input): PlanRateLimitDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.';
    }
}
