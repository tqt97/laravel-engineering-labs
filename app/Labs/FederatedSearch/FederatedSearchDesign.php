<?php

namespace App\Labs\FederatedSearch;

interface FederatedSearchStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeFederatedSearchStep implements FederatedSearchStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class FederatedSearchDesign
{
    /** @param list<FederatedSearchStep> $steps */
    public function __construct(private array $steps = [new NormalizeFederatedSearchStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'composite-search';
        return $input;
    }

    public function invariant(): string
    {
        return 'Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.';
    }
}
