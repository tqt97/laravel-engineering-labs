<?php

namespace App\Labs\PasswordOtp;

final class PasswordOtpDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'password-otp',
            'phase' => 'email-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.';
    }
}
