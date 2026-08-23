<?php

namespace App\Labs\Checkout;

interface CheckoutRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultCheckoutRule implements CheckoutRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'application-service';
        return $context;
    }
}

final class CheckoutDesign
{
    public function __construct(private CheckoutRule $rule = new DefaultCheckoutRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.';
    }
}
