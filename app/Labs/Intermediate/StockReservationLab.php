<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class StockReservationLab extends AbstractIntermediateLab
{
    protected string $key = 'stock-reservation';
    protected string $title = 'Giữ chỗ tồn kho có thời hạn';
    protected string $category = 'Reliability';
    protected string $summary = 'User giữ hàng rồi bỏ checkout làm stock bị khóa vô thời hạn.';
    protected string $problem = 'User giữ hàng rồi bỏ checkout làm stock bị khóa vô thời hạn.';
    protected string $invariant = 'Tổng reserved không vượt stock và reservation hết TTL phải trả hàng.';

    public function controls(): array
    {
        return [
            ['name' => 'mode', 'label' => 'Mode', 'type' => 'select', 'options' => ['reserve' => 'Reserve', 'expire' => 'Expire TTL', 'release' => 'Release']],
            ['name' => 'qty', 'label' => 'Qty', 'type' => 'number', 'value' => '1'],
            ['name' => 'ttl', 'label' => 'Ttl', 'type' => 'number', 'value' => '5']
        ];
    }

    public function run(array $input): array
    {
        $mode=$this->str($input,'mode','reserve'); $qty=$this->int($input,'qty',1,1,100); $ttl=$this->int($input,'ttl',5,1,3600);
        $s=$this->state->get($this->key,['stock'=>5,'reserved'=>0,'expires_at'=>null]); $ev=[];
        if($mode==='reserve'){ $available=$s['stock']-$s['reserved']; $accepted=min($qty,max(0,$available)); $s['reserved']+=$accepted; $s['expires_at']=time()+$ttl; $ev[]=LabEvidence::row('reserve',$accepted===$qty?'accepted':'warning','Giữ chỗ theo stock khả dụng.',['requested'=>$qty,'accepted'=>$accepted]); }
        elseif($mode==='expire'){ $expired=$s['expires_at']!==null && $s['expires_at']<=time()+$ttl; if($expired){$released=$s['reserved'];$s['reserved']=0;$s['expires_at']=null;$ev[]=LabEvidence::row('expire','expired','Reservation hết hạn được trả về stock.',['released'=>$released]);}else{$ev[]=LabEvidence::row('expire','info','Reservation chưa hết TTL.');}}
        else{$released=$s['reserved'];$s['reserved']=0;$s['expires_at']=null;$ev[]=LabEvidence::row('release','success','User chủ động release reservation.',['released'=>$released]);}
        $this->state->put($this->key,$s); return LabEvidence::result('ok',['stock'=>$s['stock'],'reserved'=>$s['reserved'],'available'=>$s['stock']-$s['reserved']],$ev,$s);
    }
}
