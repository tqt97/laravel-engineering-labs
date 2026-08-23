<?php

namespace App\Labs\LargeExport;

interface LargeExportRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultLargeExportRule implements LargeExportRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'generator-stream';
        return $context;
    }
}

final class LargeExportDesign
{
    public function __construct(private LargeExportRule $rule = new DefaultLargeExportRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.';
    }
}
