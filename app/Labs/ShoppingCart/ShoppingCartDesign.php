<?php

namespace App\Labs\ShoppingCart;

final readonly class ShoppingCartDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface ShoppingCartPolicy
{
    public function decide(array $context): ShoppingCartDecision;
}

final class SafeShoppingCartPolicy implements ShoppingCartPolicy
{
    public function decide(array $context): ShoppingCartDecision
    {
        if ($context === []) {
            return new ShoppingCartDecision(false, 'empty_context');
        }

        return new ShoppingCartDecision(true, 'pricing-rules', [
            'pattern' => 'Strategy, State, Pricing Rules',
            'feature' => 'shopping-cart',
        ]);
    }
}

final class ShoppingCartDesign
{
    public function __construct(private ShoppingCartPolicy $policy = new SafeShoppingCartPolicy()) {}

    public function execute(array $input): ShoppingCartDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.';
    }
}
