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
        $hour=$this->int($input,'local_hour',9,0,23);$offset=$this->int($input,'utc_offset',7,-12,14);$gap=$this->str($input,'dst_gap','no')==='yes';$utc=($hour-$offset+24)%24;$ev=[];if($gap){$ev[]=LabEvidence::row('parse','rejected','Local wall time rơi vào DST gap; yêu cầu user chọn thời điểm hợp lệ.');return LabEvidence::result('invalid_local_time',['local_hour'=>$hour],$ev);} $ev[]=LabEvidence::row('normalize','success','Convert local time thành UTC instant trước khi persist.',['local_hour'=>$hour,'offset'=>$offset,'utc_hour'=>$utc]);return LabEvidence::result('normalized',['utc_hour'=>$utc,'stored_timezone'=>'UTC'], $ev);
    }
}
