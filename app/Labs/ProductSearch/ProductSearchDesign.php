<?php

namespace App\Labs\ProductSearch;

final readonly class ProductSearchDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface ProductSearchPolicy
{
    public function decide(array $context): ProductSearchDecision;
}

final class SafeProductSearchPolicy implements ProductSearchPolicy
{
    public function decide(array $context): ProductSearchDecision
    {
        if ($context === []) {
            return new ProductSearchDecision(false, 'empty_context');
        }

        return new ProductSearchDecision(true, 'pagination-indexing', [
            'pattern' => 'Specification, Builder',
            'feature' => 'product-search',
        ]);
    }
}

final class ProductSearchDesign
{
    public function __construct(private ProductSearchPolicy $policy = new SafeProductSearchPolicy()) {}

    public function execute(array $input): ProductSearchDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.';
    }
}
