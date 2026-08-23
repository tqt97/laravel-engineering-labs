<?php

namespace App\Labs\UserOnboarding;

interface UserOnboardingStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeUserOnboardingStep implements UserOnboardingStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class UserOnboardingDesign
{
    /** @param list<UserOnboardingStep> $steps */
    public function __construct(private array $steps = [new NormalizeUserOnboardingStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'step-chain';
        return $input;
    }

    public function invariant(): string
    {
        return 'Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.';
    }
}
