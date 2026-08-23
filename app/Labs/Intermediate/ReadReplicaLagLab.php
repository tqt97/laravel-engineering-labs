<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ReadReplicaLagLab extends AbstractIntermediateLab
{
    protected string $key = 'read-replica-lag';
    protected string $title = 'Read replica lag';
    protected string $category = 'Distributed Data';
    protected string $summary = 'Vừa ghi primary xong đọc replica chưa thấy dữ liệu.';
    protected string $problem = 'Vừa ghi primary xong đọc replica chưa thấy dữ liệu.';
    protected string $invariant = 'Read-your-write phải được đảm bảo trong consistency window khi flow yêu cầu.';

    public function controls(): array
    {
        return [
            ['name' => 'primary_version', 'label' => 'Primary Version', 'type' => 'number', 'value' => '10'],
            ['name' => 'replica_version', 'label' => 'Replica Version', 'type' => 'number', 'value' => '8'],
            ['name' => 'sticky', 'label' => 'Sticky', 'type' => 'select', 'options' => ['no' => 'Read replica', 'yes' => 'Sticky primary']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
