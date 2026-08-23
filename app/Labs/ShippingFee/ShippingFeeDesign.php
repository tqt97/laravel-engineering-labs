<?php

namespace App\Labs\ShippingFee;

interface ShippingFeeStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeShippingFeeStep implements ShippingFeeStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class ShippingFeeDesign
{
    /** @param list<ShippingFeeStep> $steps */
    public function __construct(private array $steps = [new NormalizeShippingFeeStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'provider-factory';
        return $input;
    }

    public function invariant(): string
    {
        return 'Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.';
    }
}
