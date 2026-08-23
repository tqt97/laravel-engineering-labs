<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ReadReplicaLagLab extends AbstractIntermediateLab
{
    protected string $key = 'read-replica-lag';
    protected string $title = 'Read replica lag';
    protected string $category = 'Distributed Data';
    protected string $summary = 'Vừa ghi primary xong đọc replica chưa thấy dữ liệu.';
    protected string $problem = 'Vừa ghi primary xong đọc replica chưa thấy dữ liệu.';
    protected string $invariant = 'Read-your-write phải được đảm bảo trong consistency window khi flow yêu cầu.';

    public function controls(): array
    {
        return [
            ['name' => 'primary_version', 'label' => 'Primary Version', 'type' => 'number', 'value' => '10'],
            ['name' => 'replica_version', 'label' => 'Replica Version', 'type' => 'number', 'value' => '8'],
            ['name' => 'sticky', 'label' => 'Sticky', 'type' => 'select', 'options' => ['no' => 'Read replica', 'yes' => 'Sticky primary']]
        ];
    }

    public function run(array $input): array
    {
        $primary=$this->int($input,'primary_version',10,0,999);$replica=$this->int($input,'replica_version',8,0,999);$sticky=$this->str($input,'sticky','no')==='yes';$source=$sticky?'primary':'replica';$seen=$sticky?$primary:$replica;$ev=[LabEvidence::row('route',$sticky?'success':'warning',$sticky?'Consistency token buộc read về primary trong read-your-write window.':'Read replica có thể trả version cũ.',['source'=>$source,'seen'=>$seen])];return LabEvidence::result($seen===$primary?'fresh':'stale',['primary'=>$primary,'replica'=>$replica,'read_from'=>$source,'seen'=>$seen],$ev);
    }
}
