<?php

namespace App\Labs\PasswordOtp;

final readonly class PasswordOtpDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface PasswordOtpPolicy
{
    public function decide(array $context): PasswordOtpDecision;
}

final class SafePasswordOtpPolicy implements PasswordOtpPolicy
{
    public function decide(array $context): PasswordOtpDecision
    {
        if ($context === []) {
            return new PasswordOtpDecision(false, 'empty_context');
        }

        return new PasswordOtpDecision(true, 'attempt-rate-limit', [
            'pattern' => 'Strategy, State, Rate Limit',
            'feature' => 'password-otp',
        ]);
    }
}

final class PasswordOtpDesign
{
    public function __construct(private PasswordOtpPolicy $policy = new SafePasswordOtpPolicy()) {}

    public function execute(array $input): PasswordOtpDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.';
    }
}
