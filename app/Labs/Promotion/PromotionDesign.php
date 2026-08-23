<?php

namespace App\Labs\Promotion;

interface PromotionRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultPromotionRule implements PromotionRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'discount-strategy';
        return $context;
    }
}

final class PromotionDesign
{
    public function __construct(private PromotionRule $rule = new DefaultPromotionRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.';
    }
}
