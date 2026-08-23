<?php

namespace App\Labs\ReportExport;

interface ReportExportRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultReportExportRule implements ReportExportRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'format-strategy';
        return $context;
    }
}

final class ReportExportDesign
{
    public function __construct(private ReportExportRule $rule = new DefaultReportExportRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.';
    }
}
