<?php

namespace App\Labs\LargeExport;

interface LargeExportStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeLargeExportStep implements LargeExportStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class LargeExportDesign
{
    /** @param list<LargeExportStep> $steps */
    public function __construct(private array $steps = [new NormalizeLargeExportStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'chunking';
        return $input;
    }

    public function invariant(): string
    {
        return 'Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.';
    }
}
