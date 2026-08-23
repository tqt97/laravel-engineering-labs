<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class UnreadCounterLab extends AbstractIntermediateLab
{
    protected string $key = 'unread-counter';
    protected string $title = 'Unread counter nhiều thiết bị';
    protected string $category = 'Consistency';
    protected string $summary = 'Counter materialized có thể lệch khi nhiều device mark-read đồng thời.';
    protected string $problem = 'Counter materialized có thể lệch khi nhiều device mark-read đồng thời.';
    protected string $invariant = 'Counter không âm và có đường reconciliation từ source of truth.';

    public function controls(): array
    {
        return [
            ['name' => 'stored', 'label' => 'Stored', 'type' => 'number', 'value' => '12'],
            ['name' => 'actual', 'label' => 'Actual', 'type' => 'number', 'value' => '9']
        ];
    }

    public function run(array $input): array
    {
        $stored=$this->int($input,'stored',12,0,100000);$actual=$this->int($input,'actual',9,0,100000);$drift=$stored-$actual;$ev=[LabEvidence::row('materialized',$drift===0?'success':'warning','So sánh counter materialized với source of truth.',['drift'=>$drift]),LabEvidence::row('reconcile','success','Reconciliation sửa counter về giá trị nguồn.',['before'=>$stored,'after'=>$actual])];return LabEvidence::result('reconciled',['before'=>$stored,'actual'=>$actual,'drift'=>$drift,'after'=>$actual],$ev);
    }
}
