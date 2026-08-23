<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class JobProgressLab extends AbstractIntermediateLab
{
    protected string $key = 'job-progress';
    protected string $title = 'Job progress theo phần trăm';
    protected string $category = 'Async';
    protected string $summary = 'Import/export lâu khiến user không biết còn bao lâu.';
    protected string $problem = 'Import/export lâu khiến user không biết còn bao lâu.';
    protected string $invariant = 'Progress phải đơn điệu, không vượt 100% và phản ánh checkpoint đã commit.';

    public function controls(): array
    {
        return [
            ['name' => 'total', 'label' => 'Total', 'type' => 'number', 'value' => '1000'],
            ['name' => 'processed', 'label' => 'Processed', 'type' => 'number', 'value' => '430']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
