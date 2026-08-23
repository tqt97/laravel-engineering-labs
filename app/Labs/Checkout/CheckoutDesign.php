<?php

namespace App\Labs\Checkout;

interface CheckoutStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeCheckoutStep implements CheckoutStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class CheckoutDesign
{
    /** @param list<CheckoutStep> $steps */
    public function __construct(private array $steps = [new NormalizeCheckoutStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'provider-strategies';
        return $input;
    }

    public function invariant(): string
    {
        return 'Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.';
    }
}
