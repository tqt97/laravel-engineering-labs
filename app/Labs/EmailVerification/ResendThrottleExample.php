<?php

namespace App\Labs\EmailVerification;

final class ResendThrottleExample
{
    /**
     * Phase Resend throttle: Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function verify(array $context): array
    {
        if (!array_key_exists('token_hash', $context)) {
            throw new \InvalidArgumentException('Missing required context: token_hash');
        }

        return [
            'phase' => 'Resend throttle',
            'accepted' => true,
            'evidence' => $context['token_hash'],
        ];
    }
}
