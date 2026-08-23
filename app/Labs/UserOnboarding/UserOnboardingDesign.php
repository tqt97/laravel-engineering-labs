<?php

namespace App\Labs\UserOnboarding;

final class UserOnboardingDesign
{
    public function execute(array $input): array
    {
        // Baseline intentionally keeps the first requirement explicit and small.
        return [
            'feature' => 'user-onboarding',
            'phase' => 'linear-baseline',
            'accepted' => $input !== [],
            'value' => $input['value'] ?? $input['amount'] ?? $input['query'] ?? null,
        ];
    }

    public function invariant(): string
    {
        return 'Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.';
    }
}
