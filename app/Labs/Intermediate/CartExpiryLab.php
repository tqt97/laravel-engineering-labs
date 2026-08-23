<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class CartExpiryLab extends AbstractIntermediateLab
{
    protected string $key = 'cart-expiry';
    protected string $title = 'Giỏ hàng hết hạn';
    protected string $category = 'Commerce';
    protected string $summary = 'Cart stale giữ giá và stock snapshot quá lâu.';
    protected string $problem = 'Cart stale giữ giá và stock snapshot quá lâu.';
    protected string $invariant = 'Cart hết TTL phải reprice/revalidate trước checkout.';

    public function controls(): array
    {
        return [
            ['name' => 'age_minutes', 'label' => 'Age Minutes', 'type' => 'number', 'value' => '45'],
            ['name' => 'ttl_minutes', 'label' => 'Ttl Minutes', 'type' => 'number', 'value' => '30'],
            ['name' => 'price_changed', 'label' => 'Price Changed', 'type' => 'select', 'options' => ['yes' => 'Giá đã đổi', 'no' => 'Giá chưa đổi']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
