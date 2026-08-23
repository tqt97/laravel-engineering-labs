<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class CouponConcurrencyLab extends AbstractIntermediateLab
{
    protected string $key = 'coupon-concurrency';
    protected string $title = 'Coupon usage limit dưới concurrency';
    protected string $category = 'Concurrency';
    protected string $summary = 'Còn một lượt coupon nhưng nhiều checkout cùng dùng.';
    protected string $problem = 'Còn một lượt coupon nhưng nhiều checkout cùng dùng.';
    protected string $invariant = 'Số redemption thành công không vượt usage_limit và mỗi order chỉ redeem một lần.';

    public function controls(): array
    {
        return [
            ['name' => 'requests', 'label' => 'Requests', 'type' => 'number', 'value' => '8'],
            ['name' => 'remaining', 'label' => 'Remaining', 'type' => 'number', 'value' => '1'],
            ['name' => 'mode', 'label' => 'Mode', 'type' => 'select', 'options' => ['naive' => 'Naive', 'atomic' => 'Atomic']]
        ];
    }

    public function run(array $input): array
    {
        $requests=$this->int($input,'requests',8,1,1000);$remaining=$this->int($input,'remaining',1,0,1000);$mode=$this->str($input,'mode','atomic');$accepted=$mode==='naive'?$requests:min($requests,$remaining);$after=max(0,$remaining-$accepted);$ev=[];
        $ev[]=LabEvidence::row('concurrent-check',$mode==='naive'?'warning':'info',$mode==='naive'?'Mọi request cùng đọc remaining trước khi ghi.':'Atomic condition gộp check + consume.',['requests'=>$requests,'remaining_before'=>$remaining]);$ev[]=LabEvidence::row('consume',$accepted>$remaining?'failure':'success',$accepted>$remaining?'Usage limit bị vượt.':'Usage limit được giữ.',['accepted'=>$accepted]);return LabEvidence::result($accepted>$remaining?'oversubscribed':'safe',['accepted'=>$accepted,'remaining'=>$after,'limit_breached'=>$accepted>$remaining?'yes':'no'],$ev);
    }
}
