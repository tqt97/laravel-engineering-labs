<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class CouponConcurrencyLab extends AbstractIntermediateLab
{
    protected string $key = 'coupon-concurrency';
    protected string $title = 'Coupon usage limit dưới concurrency';
    protected string $category = 'Concurrency';
    protected string $summary = 'Còn một lượt coupon nhưng nhiều checkout cùng dùng.';
    protected string $problem = 'Còn một lượt coupon nhưng nhiều checkout cùng dùng.';
    protected string $invariant = 'Số redemption thành công không vượt usage_limit và mỗi order chỉ redeem một lần.';

    public function controls(): array
    {
        return [
            ['name' => 'requests', 'label' => 'Requests', 'type' => 'number', 'value' => '8'],
            ['name' => 'remaining', 'label' => 'Remaining', 'type' => 'number', 'value' => '1'],
            ['name' => 'mode', 'label' => 'Mode', 'type' => 'select', 'options' => ['naive' => 'Naive', 'atomic' => 'Atomic']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
