<?php

namespace App\Labs\ShippingFee;

final readonly class ShippingFeeDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface ShippingFeePolicy
{
    public function decide(array $context): ShippingFeeDecision;
}

final class SafeShippingFeePolicy implements ShippingFeePolicy
{
    public function decide(array $context): ShippingFeeDecision
    {
        if ($context === []) {
            return new ShippingFeeDecision(false, 'empty_context');
        }

        return new ShippingFeeDecision(true, 'selection-policy', [
            'pattern' => 'Strategy, Factory, Selection Policy',
            'feature' => 'shipping-fee',
        ]);
    }
}

final class ShippingFeeDesign
{
    public function __construct(private ShippingFeePolicy $policy = new SafeShippingFeePolicy()) {}

    public function execute(array $input): ShippingFeeDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.';
    }
}
