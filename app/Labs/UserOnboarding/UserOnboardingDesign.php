<?php

namespace App\Labs\UserOnboarding;

final readonly class UserOnboardingDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface UserOnboardingPolicy
{
    public function decide(array $context): UserOnboardingDecision;
}

final class SafeUserOnboardingPolicy implements UserOnboardingPolicy
{
    public function decide(array $context): UserOnboardingDecision
    {
        if ($context === []) {
            return new UserOnboardingDecision(false, 'empty_context');
        }

        return new UserOnboardingDecision(true, 'resume-checkpoint', [
            'pattern' => 'State, Chain of Responsibility',
            'feature' => 'user-onboarding',
        ]);
    }
}

final class UserOnboardingDesign
{
    public function __construct(private UserOnboardingPolicy $policy = new SafeUserOnboardingPolicy()) {}

    public function execute(array $input): UserOnboardingDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.';
    }
}
