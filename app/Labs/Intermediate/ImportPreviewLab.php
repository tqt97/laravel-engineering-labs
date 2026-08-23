<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ImportPreviewLab extends AbstractIntermediateLab
{
    protected string $key = 'import-preview';
    protected string $title = 'Import có preview trước commit';
    protected string $category = 'Data Pipeline';
    protected string $summary = 'File import sai nhưng dữ liệu đã ghi nửa chừng.';
    protected string $problem = 'File import sai nhưng dữ liệu đã ghi nửa chừng.';
    protected string $invariant = 'Preview không tạo side effect; commit chỉ chạy khi toàn bộ row đạt policy.';

    public function controls(): array
    {
        return [
            ['name' => 'rows', 'label' => 'Rows', 'type' => 'number', 'value' => '100'],
            ['name' => 'invalid_rows', 'label' => 'Invalid Rows', 'type' => 'number', 'value' => '3'],
            ['name' => 'action', 'label' => 'Action', 'type' => 'select', 'options' => ['preview' => 'Preview', 'commit' => 'Commit']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
