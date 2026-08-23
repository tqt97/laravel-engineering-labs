<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class AppointmentConflictLab extends AbstractIntermediateLab
{
    protected string $key = 'appointment-conflict';
    protected string $title = 'Đặt lịch tránh trùng slot';
    protected string $category = 'Concurrency';
    protected string $summary = 'Hai người có thể đặt cùng một khung giờ nếu chỉ check rồi insert.';
    protected string $problem = 'Hai người có thể đặt cùng một khung giờ nếu chỉ check rồi insert.';
    protected string $invariant = 'Một resource không có hai appointment active chồng cùng slot.';

    public function controls(): array
    {
        return [
            ['name' => 'mode', 'label' => 'Mode', 'type' => 'select', 'options' => ['naive' => 'Naive check-then-book', 'safe' => 'Constraint-safe']],
            ['name' => 'slot', 'label' => 'Slot', 'type' => 'text', 'value' => '2026-08-24T09:00']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
