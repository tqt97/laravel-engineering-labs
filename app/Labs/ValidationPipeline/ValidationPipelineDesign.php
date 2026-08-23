<?php

namespace App\Labs\ValidationPipeline;

final readonly class ValidationPipelineDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface ValidationPipelinePolicy
{
    public function decide(array $context): ValidationPipelineDecision;
}

final class SafeValidationPipelinePolicy implements ValidationPipelinePolicy
{
    public function decide(array $context): ValidationPipelineDecision
    {
        if ($context === []) {
            return new ValidationPipelineDecision(false, 'empty_context');
        }

        return new ValidationPipelineDecision(true, 'error-aggregation', [
            'pattern' => 'Chain of Responsibility, Specification',
            'feature' => 'validation-pipeline',
        ]);
    }
}

final class ValidationPipelineDesign
{
    public function __construct(private ValidationPipelinePolicy $policy = new SafeValidationPipelinePolicy()) {}

    public function execute(array $input): ValidationPipelineDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.';
    }
}
