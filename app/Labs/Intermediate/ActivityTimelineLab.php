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
        $size=$this->int($input,'page_size',5,1,100);$same=$this->int($input,'same_timestamp',3,1,100);$ev=[LabEvidence::row('ordering','warning','Timestamp đơn lẻ không tạo total order khi nhiều event cùng thời điểm.',['same_timestamp'=>$same]),LabEvidence::row('cursor','success','Cursor dùng (occurred_at,id) nên page boundary ổn định.',['page_size'=>$size])];return LabEvidence::result('stable_cursor',['page_size'=>$size,'cursor_fields'=>2],$ev);
    }
}
