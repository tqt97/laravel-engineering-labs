<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ApiDeduplicationLab extends AbstractIntermediateLab
{
    protected string $key = 'api-deduplication';
    protected string $title = 'API request deduplication';
    protected string $category = 'Reliability';
    protected string $summary = 'Double-click hoặc retry client tạo side effect trùng.';
    protected string $problem = 'Double-click hoặc retry client tạo side effect trùng.';
    protected string $invariant = 'Cùng idempotency key + payload nhận cùng canonical response; payload khác phải conflict.';

    public function controls(): array
    {
        return [
            ['name' => 'requests', 'label' => 'Requests', 'type' => 'number', 'value' => '6'],
            ['name' => 'same_payload', 'label' => 'Same Payload', 'type' => 'select', 'options' => ['yes' => 'Cùng payload', 'no' => 'Payload thay đổi']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
