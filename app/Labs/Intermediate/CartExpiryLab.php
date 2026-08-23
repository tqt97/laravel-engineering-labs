<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class CartExpiryLab extends AbstractIntermediateLab
{
    protected string $key = 'cart-expiry';
    protected string $title = 'Giỏ hàng hết hạn';
    protected string $category = 'Commerce';
    protected string $summary = 'Cart stale giữ giá và stock snapshot quá lâu.';
    protected string $problem = 'Cart stale giữ giá và stock snapshot quá lâu.';
    protected string $invariant = 'Cart hết TTL phải reprice/revalidate trước checkout.';

    public function controls(): array
    {
        return [
            ['name' => 'age_minutes', 'label' => 'Age Minutes', 'type' => 'number', 'value' => '45'],
            ['name' => 'ttl_minutes', 'label' => 'Ttl Minutes', 'type' => 'number', 'value' => '30'],
            ['name' => 'price_changed', 'label' => 'Price Changed', 'type' => 'select', 'options' => ['yes' => 'Giá đã đổi', 'no' => 'Giá chưa đổi']]
        ];
    }

    public function run(array $input): array
    {
        $age=$this->int($input,'age_minutes',45,0,10000);$ttl=$this->int($input,'ttl_minutes',30,1,10000);$changed=$this->str($input,'price_changed','yes')==='yes';$expired=$age>$ttl;$ev=[];
        $ev[]=LabEvidence::row('expiry',$expired?'expired':'success',$expired?'Cart vượt TTL.':'Cart còn trong TTL.',['age'=>$age,'ttl'=>$ttl]); if($expired){$ev[]=LabEvidence::row('revalidate',$changed?'warning':'success',$changed?'Giá/stock đã đổi; checkout phải dùng snapshot mới.':'Revalidation không phát hiện thay đổi.');}
        return LabEvidence::result($expired?'revalidate':'fresh',['expired'=>$expired?'yes':'no','reprice'=>$expired&&$changed?'required':'no'],$ev);
    }
}
