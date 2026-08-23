<?php

namespace App\Labs\ReportExport;

final readonly class ReportExportDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface ReportExportPolicy
{
    public function decide(array $context): ReportExportDecision;
}

final class SafeReportExportPolicy implements ReportExportPolicy
{
    public function decide(array $context): ReportExportDecision
    {
        if ($context === []) {
            return new ReportExportDecision(false, 'empty_context');
        }

        return new ReportExportDecision(true, 'template-method', [
            'pattern' => 'Strategy, Factory, Template Method',
            'feature' => 'report-export',
        ]);
    }
}

final class ReportExportDesign
{
    public function __construct(private ReportExportPolicy $policy = new SafeReportExportPolicy()) {}

    public function execute(array $input): ReportExportDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.';
    }
}
