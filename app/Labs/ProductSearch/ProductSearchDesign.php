<?php

namespace App\Labs\ProductSearch;

interface ProductSearchRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultProductSearchRule implements ProductSearchRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'specifications';
        return $context;
    }
}

final class ProductSearchDesign
{
    public function __construct(private ProductSearchRule $rule = new DefaultProductSearchRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.';
    }
}
