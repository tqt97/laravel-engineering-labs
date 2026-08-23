<?php

namespace App\Labs\Promotion;

final readonly class PromotionDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface PromotionPolicy
{
    public function decide(array $context): PromotionDecision;
}

final class SafePromotionPolicy implements PromotionPolicy
{
    public function decide(array $context): PromotionDecision
    {
        if ($context === []) {
            return new PromotionDecision(false, 'empty_context');
        }

        return new PromotionDecision(true, 'promotion-chain', [
            'pattern' => 'Strategy, Specification, Chain of Responsibility',
            'feature' => 'promotion',
        ]);
    }
}

final class PromotionDesign
{
    public function __construct(private PromotionPolicy $policy = new SafePromotionPolicy()) {}

    public function execute(array $input): PromotionDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.';
    }
}
