<?php

namespace App\Labs\PlanRateLimit;

interface PlanRateLimitStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizePlanRateLimitStep implements PlanRateLimitStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class PlanRateLimitDesign
{
    /** @param list<PlanRateLimitStep> $steps */
    public function __construct(private array $steps = [new NormalizePlanRateLimitStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'limiter-strategy';
        return $input;
    }

    public function invariant(): string
    {
        return 'Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.';
    }
}
