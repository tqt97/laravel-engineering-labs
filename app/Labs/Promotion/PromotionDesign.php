<?php

namespace App\Labs\Promotion;

interface PromotionStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizePromotionStep implements PromotionStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class PromotionDesign
{
    /** @param list<PromotionStep> $steps */
    public function __construct(private array $steps = [new NormalizePromotionStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'eligibility-spec';
        return $input;
    }

    public function invariant(): string
    {
        return 'Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.';
    }
}
