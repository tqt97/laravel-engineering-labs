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
        $mode=$this->str($input,'mode','safe');$slot=$this->str($input,'slot','2026-08-24T09:00');$s=$this->state->get($this->key,['slots'=>[]]);$exists=in_array($slot,$s['slots'],true);$ev=[];
        if($mode==='naive'){ $s['slots'][]=$slot;$ev[]=LabEvidence::row('check-then-insert',$exists?'warning':'accepted','Naive flow không có DB guarantee; concurrent request có thể cùng pass check.',['already_existed'=>$exists]); }
        elseif($exists){$ev[]=LabEvidence::row('constraint','conflict','Slot đã được giữ; unique/exclusion constraint từ chối booking thứ hai.',['slot'=>$slot]);}
        else{$s['slots'][]=$slot;$ev[]=LabEvidence::row('constraint','success','Booking được ghi dưới constraint bảo vệ slot.',['slot'=>$slot]);}
        $this->state->put($this->key,$s);return LabEvidence::result($exists&&$mode==='safe'?'conflict':'booked',['bookings'=>count($s['slots']),'duplicates'=>count($s['slots'])-count(array_unique($s['slots']))],$ev,$s);
    }
}
