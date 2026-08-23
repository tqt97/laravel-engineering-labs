<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class UnreadCounterLab extends AbstractIntermediateLab
{
    protected string $key = 'unread-counter';
    protected string $title = 'Unread counter nhiều thiết bị';
    protected string $category = 'Consistency';
    protected string $summary = 'Counter materialized có thể lệch khi nhiều device mark-read đồng thời.';
    protected string $problem = 'Counter materialized có thể lệch khi nhiều device mark-read đồng thời.';
    protected string $invariant = 'Counter không âm và có đường reconciliation từ source of truth.';

    public function controls(): array
    {
        return [
            ['name' => 'stored', 'label' => 'Stored', 'type' => 'number', 'value' => '12'],
            ['name' => 'actual', 'label' => 'Actual', 'type' => 'number', 'value' => '9']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
