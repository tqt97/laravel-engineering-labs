<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class InventoryTransferLab extends AbstractIntermediateLab
{
    protected string $key = 'inventory-transfer';
    protected string $title = 'Inventory transfer giữa kho';
    protected string $category = 'Inventory';
    protected string $summary = 'Source giảm nhưng destination chưa tăng tạo mất stock logic.';
    protected string $problem = 'Source giảm nhưng destination chưa tăng tạo mất stock logic.';
    protected string $invariant = 'Transfer phải có ledger cân bằng; trạng thái incomplete cần retry/compensation.';

    public function controls(): array
    {
        return [
            ['name' => 'source_stock', 'label' => 'Source Stock', 'type' => 'number', 'value' => '10'],
            ['name' => 'qty', 'label' => 'Qty', 'type' => 'number', 'value' => '4'],
            ['name' => 'destination_fail', 'label' => 'Destination Fail', 'type' => 'select', 'options' => ['no' => 'Destination OK', 'yes' => 'Destination fail']]
        ];
    }

    public function run(array $input): array
    {
        $source=$this->int($input,'source_stock',10,0,100000);$qty=$this->int($input,'qty',4,1,100000);$fail=$this->str($input,'destination_fail','no')==='yes';$ev=[];if($qty>$source){$ev[]=LabEvidence::row('reserve','rejected','Source warehouse không đủ stock.');return LabEvidence::result('rejected',['source'=>$source],$ev);} $ev[]=LabEvidence::row('debit','success','Ledger ghi debit source.',['qty'=>$qty]);if($fail){$ev[]=LabEvidence::row('credit','failure','Destination credit thất bại; transfer giữ trạng thái pending/compensating.');$ev[]=LabEvidence::row('compensate','success','Compensation ledger trả lại source thay vì sửa số trực tiếp.');$out='compensated';}else{$ev[]=LabEvidence::row('credit','success','Destination credit thành công; ledger cân bằng.');$out='completed';}return LabEvidence::result($out,['source_after'=>$fail?$source:$source-$qty,'destination_delta'=>$fail?0:$qty,'balanced'=>'yes'],$ev);
    }
}
