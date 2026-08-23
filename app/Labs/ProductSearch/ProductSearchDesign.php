<?php

namespace App\Labs\ProductSearch;

interface ProductSearchStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeProductSearchStep implements ProductSearchStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class ProductSearchDesign
{
    /** @param list<ProductSearchStep> $steps */
    public function __construct(private array $steps = [new NormalizeProductSearchStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'query-builder';
        return $input;
    }

    public function invariant(): string
    {
        return 'Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.';
    }
}
