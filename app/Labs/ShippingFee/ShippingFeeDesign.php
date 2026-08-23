<?php

namespace App\Labs\ShippingFee;

interface ShippingFeeRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultShippingFeeRule implements ShippingFeeRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'provider-strategy';
        return $context;
    }
}

final class ShippingFeeDesign
{
    public function __construct(private ShippingFeeRule $rule = new DefaultShippingFeeRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.';
    }
}
