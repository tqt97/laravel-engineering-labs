<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ActivityTimelineLab extends AbstractIntermediateLab
{
    protected string $key = 'activity-timeline';
    protected string $title = 'Recent activity / timeline ổn định';
    protected string $category = 'Data Access';
    protected string $summary = 'Offset pagination bị skip/duplicate khi event mới chèn vào đầu feed.';
    protected string $problem = 'Offset pagination bị skip/duplicate khi event mới chèn vào đầu feed.';
    protected string $invariant = 'Cursor phải dùng ordering ổn định gồm timestamp + unique id.';

    public function controls(): array
    {
        return [
            ['name' => 'page_size', 'label' => 'Page Size', 'type' => 'number', 'value' => '5'],
            ['name' => 'same_timestamp', 'label' => 'Same Timestamp', 'type' => 'number', 'value' => '3']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
