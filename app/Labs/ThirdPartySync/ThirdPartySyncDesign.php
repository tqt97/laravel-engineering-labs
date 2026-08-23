<?php

namespace App\Labs\ThirdPartySync;

interface ThirdPartySyncStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeThirdPartySyncStep implements ThirdPartySyncStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class ThirdPartySyncDesign
{
    /** @param list<ThirdPartySyncStep> $steps */
    public function __construct(private array $steps = [new NormalizeThirdPartySyncStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'domain-mapper';
        return $input;
    }

    public function invariant(): string
    {
        return 'Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.';
    }
}
