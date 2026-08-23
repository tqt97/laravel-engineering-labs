<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class AutocompleteLab extends AbstractIntermediateLab
{
    protected string $key = 'autocomplete';
    protected string $title = 'Search autocomplete hiệu quả';
    protected string $category = 'Performance';
    protected string $summary = 'Mỗi keystroke gọi API gây tải lớn và response cũ có thể đè response mới.';
    protected string $problem = 'Mỗi keystroke gọi API gây tải lớn và response cũ có thể đè response mới.';
    protected string $invariant = 'Chỉ query sau debounce/min length và chỉ render response của request mới nhất.';

    public function controls(): array
    {
        return [
            ['name' => 'keystrokes', 'label' => 'Keystrokes', 'type' => 'number', 'value' => '8'],
            ['name' => 'debounce_ms', 'label' => 'Debounce Ms', 'type' => 'number', 'value' => '300'],
            ['name' => 'typing_interval_ms', 'label' => 'Typing Interval Ms', 'type' => 'number', 'value' => '80']
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
