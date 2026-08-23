<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class SensitiveExportLab extends AbstractIntermediateLab
{
    protected string $key = 'sensitive-export';
    protected string $title = 'CSV export bảo vệ dữ liệu nhạy cảm';
    protected string $category = 'Security';
    protected string $summary = 'Role khác nhau không được thấy cùng tập cột dữ liệu.';
    protected string $problem = 'Role khác nhau không được thấy cùng tập cột dữ liệu.';
    protected string $invariant = 'Projection/masking phải được quyết định server-side và audit được.';

    public function controls(): array
    {
        return [
            ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['admin' => 'Admin', 'manager' => 'Manager', 'support' => 'Support']],
            ['name' => 'rows', 'label' => 'Rows', 'type' => 'number', 'value' => '100']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
