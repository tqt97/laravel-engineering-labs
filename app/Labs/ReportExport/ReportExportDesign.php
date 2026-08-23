<?php

namespace App\Labs\ReportExport;

interface ReportExportStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeReportExportStep implements ReportExportStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class ReportExportDesign
{
    /** @param list<ReportExportStep> $steps */
    public function __construct(private array $steps = [new NormalizeReportExportStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'exporter-factory';
        return $input;
    }

    public function invariant(): string
    {
        return 'Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.';
    }
}
