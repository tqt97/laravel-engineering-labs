<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class JobCancellationLab extends AbstractIntermediateLab
{
    protected string $key = 'job-cancellation';
    protected string $title = 'Cancel long-running job';
    protected string $category = 'Async';
    protected string $summary = 'User muốn dừng job nhưng worker đang xử lý hàng nghìn item.';
    protected string $problem = 'User muốn dừng job nhưng worker đang xử lý hàng nghìn item.';
    protected string $invariant = 'Cancellation chỉ có hiệu lực tại safe checkpoint và không rollback phần đã commit.';

    public function controls(): array
    {
        return [
            ['name' => 'total_chunks', 'label' => 'Total Chunks', 'type' => 'number', 'value' => '20'],
            ['name' => 'cancel_at', 'label' => 'Cancel At', 'type' => 'number', 'value' => '7']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
