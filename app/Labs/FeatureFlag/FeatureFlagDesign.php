<?php

namespace App\Labs\FeatureFlag;

interface FeatureFlagStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeFeatureFlagStep implements FeatureFlagStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class FeatureFlagDesign
{
    /** @param list<FeatureFlagStep> $steps */
    public function __construct(private array $steps = [new NormalizeFeatureFlagStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'target-specifications';
        return $input;
    }

    public function invariant(): string
    {
        return 'Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.';
    }
}
