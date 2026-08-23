<?php

namespace App\Labs\PlanRateLimit;

interface PlanRateLimitRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultPlanRateLimitRule implements PlanRateLimitRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'plan-policy';
        return $context;
    }
}

final class PlanRateLimitDesign
{
    public function __construct(private PlanRateLimitRule $rule = new DefaultPlanRateLimitRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.';
    }
}
