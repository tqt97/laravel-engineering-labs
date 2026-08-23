<?php

namespace App\Labs\PasswordOtp;

interface PasswordOtpStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizePasswordOtpStep implements PasswordOtpStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class PasswordOtpDesign
{
    /** @param list<PasswordOtpStep> $steps */
    public function __construct(private array $steps = [new NormalizePasswordOtpStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'otp-state';
        return $input;
    }

    public function invariant(): string
    {
        return 'OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.';
    }
}
