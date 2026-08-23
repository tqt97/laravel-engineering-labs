<?php

namespace App\Labs\PasswordOtp;

interface PasswordOtpRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultPasswordOtpRule implements PasswordOtpRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'delivery-strategy';
        return $context;
    }
}

final class PasswordOtpDesign
{
    public function __construct(private PasswordOtpRule $rule = new DefaultPasswordOtpRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.';
    }
}
