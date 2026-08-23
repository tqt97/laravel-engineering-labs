<?php

namespace App\Labs\ValidationPipeline;

interface ValidationPipelineStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeValidationPipelineStep implements ValidationPipelineStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class ValidationPipelineDesign
{
    /** @param list<ValidationPipelineStep> $steps */
    public function __construct(private array $steps = [new NormalizeValidationPipelineStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'validation-chain';
        return $input;
    }

    public function invariant(): string
    {
        return 'Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.';
    }
}
