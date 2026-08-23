<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class OptimisticEditLab extends AbstractIntermediateLab
{
    protected string $key = 'optimistic-edit';
    protected string $title = 'Optimistic edit conflict';
    protected string $category = 'Concurrency';
    protected string $summary = 'Hai tab sửa cùng record làm last-write-wins ghi đè im lặng.';
    protected string $problem = 'Hai tab sửa cùng record làm last-write-wins ghi đè im lặng.';
    protected string $invariant = 'Update chỉ thành công khi client_version bằng server_version.';

    public function controls(): array
    {
        return [
            ['name' => 'server_version', 'label' => 'Server Version', 'type' => 'number', 'value' => '7'],
            ['name' => 'client_version', 'label' => 'Client Version', 'type' => 'number', 'value' => '6']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
