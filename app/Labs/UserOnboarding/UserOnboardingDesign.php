<?php

namespace App\Labs\UserOnboarding;

interface UserOnboardingRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultUserOnboardingRule implements UserOnboardingRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'onboarding-state';
        return $context;
    }
}

final class UserOnboardingDesign
{
    public function __construct(private UserOnboardingRule $rule = new DefaultUserOnboardingRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.';
    }
}
