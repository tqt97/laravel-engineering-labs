<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class AutocompleteLab extends AbstractIntermediateLab
{
    protected string $key = 'autocomplete';
    protected string $title = 'Search autocomplete hiệu quả';
    protected string $category = 'Performance';
    protected string $summary = 'Mỗi keystroke gọi API gây tải lớn và response cũ có thể đè response mới.';
    protected string $problem = 'Mỗi keystroke gọi API gây tải lớn và response cũ có thể đè response mới.';
    protected string $invariant = 'Chỉ query sau debounce/min length và chỉ render response của request mới nhất.';

    public function controls(): array
    {
        return [
            ['name' => 'keystrokes', 'label' => 'Keystrokes', 'type' => 'number', 'value' => '8'],
            ['name' => 'debounce_ms', 'label' => 'Debounce Ms', 'type' => 'number', 'value' => '300'],
            ['name' => 'typing_interval_ms', 'label' => 'Typing Interval Ms', 'type' => 'number', 'value' => '80']
        ];
    }

    public function run(array $input): array
    {
        $keys=$this->int($input,'keystrokes',8,1,100);$debounce=$this->int($input,'debounce_ms',300,0,5000);$interval=$this->int($input,'typing_interval_ms',80,1,5000);$naive=$keys;$debounced=$interval<$debounce?1:$keys;$ev=[LabEvidence::row('typing','warning','Naive implementation query mỗi keystroke.',['requests'=>$naive]),LabEvidence::row('debounce','success','Debounce giảm request burst và request id chống stale response.',['requests'=>$debounced])];return LabEvidence::result('optimized',['naive requests'=>$naive,'debounced requests'=>$debounced,'saved'=>$naive-$debounced],$ev);
    }
}
