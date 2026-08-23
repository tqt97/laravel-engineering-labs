<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class EmailDeduplicationLab extends AbstractIntermediateLab
{
    protected string $key = 'email-deduplication';
    protected string $title = 'Gửi email tránh duplicate';
    protected string $category = 'Reliability';
    protected string $summary = 'Queue retry sau timeout có thể gửi cùng email nhiều lần.';
    protected string $problem = 'Queue retry sau timeout có thể gửi cùng email nhiều lần.';
    protected string $invariant = 'Một delivery key chỉ tạo một side effect gửi mail logic.';

    public function controls(): array
    {
        return [
            ['name' => 'requests', 'label' => 'Requests', 'type' => 'number', 'value' => '8'],
            ['name' => 'delivery_key', 'label' => 'Delivery Key', 'type' => 'text', 'value' => 'invoice:1001:issued']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
