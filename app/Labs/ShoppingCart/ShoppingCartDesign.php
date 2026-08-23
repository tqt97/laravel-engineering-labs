<?php

namespace App\Labs\ShoppingCart;

interface ShoppingCartStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeShoppingCartStep implements ShoppingCartStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class ShoppingCartDesign
{
    /** @param list<ShoppingCartStep> $steps */
    public function __construct(private array $steps = [new NormalizeShoppingCartStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'cart-state';
        return $input;
    }

    public function invariant(): string
    {
        return 'Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.';
    }
}
