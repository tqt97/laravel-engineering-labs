<?php

namespace App\Labs\ValidationPipeline;

interface ValidationPipelineRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultValidationPipelineRule implements ValidationPipelineRule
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

final class ValidationPipelineDesign
{
    public function __construct(private ValidationPipelineRule $rule = new DefaultValidationPipelineRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.';
    }
}
