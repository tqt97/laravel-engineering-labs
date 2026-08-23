<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class PaymentReconciliationLab extends AbstractIntermediateLab
{
    protected string $key = 'payment-reconciliation';
    protected string $title = 'Payment reconciliation';
    protected string $category = 'Payments';
    protected string $summary = 'Provider/bank statement và DB local có thể lệch trạng thái hoặc số tiền.';
    protected string $problem = 'Provider/bank statement và DB local có thể lệch trạng thái hoặc số tiền.';
    protected string $invariant = 'Chỉ auto-match khi identity + amount + currency đạt policy; còn lại vào exception queue.';

    public function controls(): array
    {
        return [
            ['name' => 'local_amount', 'label' => 'Local Amount', 'type' => 'number', 'value' => '150000'],
            ['name' => 'provider_amount', 'label' => 'Provider Amount', 'type' => 'number', 'value' => '150000'],
            ['name' => 'same_reference', 'label' => 'Same Reference', 'type' => 'select', 'options' => ['yes' => 'Cùng reference', 'no' => 'Khác reference']]
        ];
    }

    public function run(array $input): array
    {
        $local=$this->int($input,'local_amount',150000,0,1000000000);$provider=$this->int($input,'provider_amount',150000,0,1000000000);$same=$this->str($input,'same_reference','yes')==='yes';$match=$same&&$local===$provider;$ev=[LabEvidence::row('match',$match?'success':'warning',$match?'Reference + amount match; có thể auto-reconcile.':'Không đủ confidence; đưa exception queue để review.',['local'=>$local,'provider'=>$provider,'same_reference'=>$same])];return LabEvidence::result($match?'matched':'exception',['difference'=>$provider-$local,'auto_match'=>$match?'yes':'no'],$ev);
    }
}
