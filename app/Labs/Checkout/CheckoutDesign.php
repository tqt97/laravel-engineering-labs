<?php

namespace App\Labs\Checkout;

final readonly class CheckoutDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface CheckoutPolicy
{
    public function decide(array $context): CheckoutDecision;
}

final class SafeCheckoutPolicy implements CheckoutPolicy
{
    public function decide(array $context): CheckoutDecision
    {
        if ($context === []) {
            return new CheckoutDecision(false, 'empty_context');
        }

        return new CheckoutDecision(true, 'transaction-boundary', [
            'pattern' => 'Facade/Application Service, Strategy',
            'feature' => 'checkout',
        ]);
    }
}

final class CheckoutDesign
{
    public function __construct(private CheckoutPolicy $policy = new SafeCheckoutPolicy()) {}

    public function execute(array $input): CheckoutDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.';
    }
}
