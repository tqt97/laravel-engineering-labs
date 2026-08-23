<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ApprovalDelegationLab extends AbstractIntermediateLab
{
    protected string $key = 'approval-delegation';
    protected string $title = 'Approval có delegation';
    protected string $category = 'Workflow';
    protected string $summary = 'Manager nghỉ phép làm request bị kẹt hoặc approve sai người.';
    protected string $problem = 'Manager nghỉ phép làm request bị kẹt hoặc approve sai người.';
    protected string $invariant = 'Delegation chỉ hợp lệ trong cửa sổ và mọi quyết định giữ audit principal + actor.';

    public function controls(): array
    {
        return [
            ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'value' => '5000000'],
            ['name' => 'manager_away', 'label' => 'Manager Away', 'type' => 'select', 'options' => ['yes' => 'Manager vắng', 'no' => 'Manager có mặt']],
            ['name' => 'delegation_active', 'label' => 'Delegation Active', 'type' => 'select', 'options' => ['yes' => 'Delegation active', 'no' => 'Không delegation']]
        ];
    }

    public function run(array $input): array
    {
        $amount=$this->int($input,'amount',5000000,0,1000000000);$away=$this->str($input,'manager_away','yes')==='yes';$deleg=$this->str($input,'delegation_active','yes')==='yes';$actor=(!$away?'manager':($deleg?'delegate':'none'));$ev=[LabEvidence::row('resolve',$actor==='none'?'blocked':'success',$actor==='none'?'Manager vắng và không có delegation hợp lệ.':'Resolve actor thực thi nhưng giữ principal gốc trong audit.',['principal'=>'manager','actor'=>$actor,'amount'=>$amount])];return LabEvidence::result($actor==='none'?'waiting':'routed',['principal'=>'manager','actor'=>$actor],$ev);
    }
}
