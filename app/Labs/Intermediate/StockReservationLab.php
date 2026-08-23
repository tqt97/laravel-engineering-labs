<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class StockReservationLab extends AbstractIntermediateLab
{
    protected string $key = 'stock-reservation';
    protected string $title = 'Giữ chỗ tồn kho có thời hạn';
    protected string $category = 'Reliability';
    protected string $summary = 'User giữ hàng rồi bỏ checkout làm stock bị khóa vô thời hạn.';
    protected string $problem = 'User giữ hàng rồi bỏ checkout làm stock bị khóa vô thời hạn.';
    protected string $invariant = 'Tổng reserved không vượt stock và reservation hết TTL phải trả hàng.';

    public function controls(): array
    {
        return [
            ['name' => 'mode', 'label' => 'Mode', 'type' => 'select', 'options' => ['reserve' => 'Reserve', 'expire' => 'Expire TTL', 'release' => 'Release']],
            ['name' => 'qty', 'label' => 'Qty', 'type' => 'number', 'value' => '1'],
            ['name' => 'ttl', 'label' => 'Ttl', 'type' => 'number', 'value' => '5']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
