<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class TimezoneBookingLab extends AbstractIntermediateLab
{
    protected string $key = 'timezone-booking';
    protected string $title = 'Timezone booking & DST';
    protected string $category = 'Date/Time';
    protected string $summary = 'Lưu local time khiến cùng lịch hiển thị sai khi user ở timezone/DST khác.';
    protected string $problem = 'Lưu local time khiến cùng lịch hiển thị sai khi user ở timezone/DST khác.';
    protected string $invariant = 'Persist UTC instant; timezone chỉ dùng để parse/display và validate DST boundary.';

    public function controls(): array
    {
        return [
            ['name' => 'local_hour', 'label' => 'Local Hour', 'type' => 'number', 'value' => '9'],
            ['name' => 'utc_offset', 'label' => 'Utc Offset', 'type' => 'number', 'value' => '7'],
            ['name' => 'dst_gap', 'label' => 'Dst Gap', 'type' => 'select', 'options' => ['no' => 'Normal time', 'yes' => 'DST gap']]
        ];
    }

    public function run(array $input): array
    {

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
