<?php

namespace App\Labs\ShoppingCart;

interface ShoppingCartRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultShoppingCartRule implements ShoppingCartRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'pricing-strategy';
        return $context;
    }
}

final class ShoppingCartDesign
{
    public function __construct(private ShoppingCartRule $rule = new DefaultShoppingCartRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.';
    }
}
