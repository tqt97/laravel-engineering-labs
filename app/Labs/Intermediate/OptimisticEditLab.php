<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class OptimisticEditLab extends AbstractIntermediateLab
{
    protected string $key = 'optimistic-edit';
    protected string $title = 'Optimistic edit conflict';
    protected string $category = 'Concurrency';
    protected string $summary = 'Hai tab sửa cùng record làm last-write-wins ghi đè im lặng.';
    protected string $problem = 'Hai tab sửa cùng record làm last-write-wins ghi đè im lặng.';
    protected string $invariant = 'Update chỉ thành công khi client_version bằng server_version.';

    public function controls(): array
    {
        return [
            ['name' => 'server_version', 'label' => 'Server Version', 'type' => 'number', 'value' => '7'],
            ['name' => 'client_version', 'label' => 'Client Version', 'type' => 'number', 'value' => '6']
        ];
    }

    public function run(array $input): array
    {
        $server=$this->int($input,'server_version',7,0,999999);$client=$this->int($input,'client_version',6,0,999999);$match=$server===$client;$ev=[LabEvidence::row('compare',$match?'success':'conflict',$match?'Version match; UPDATE ... WHERE version=? được phép.':'Stale client; trả 409 cùng current representation.',['server'=>$server,'client'=>$client])];return LabEvidence::result($match?'updated':'conflict',['server_version'=>$server,'client_version'=>$client,'next_version'=>$match?$server+1:$server],$ev);
    }
}
