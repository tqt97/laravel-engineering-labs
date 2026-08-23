<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;
use App\Labs\Support\LabEvidence;

final class DeadlockReproductionLab extends AbstractRoadmapLab
{
    protected string $key = 'deadlock-reproduction';
    protected string $title = "Deadlock reproduction";
    protected string $category = 'Level 3 · Baseline';
    protected string $level = 'Level 3';
    protected string $summary = "hai transaction lock ngược thứ tự";
    protected string $problem = "hai transaction lock ngược thứ tự";
    protected string $invariant = "Invariant mục tiêu: lock ordering, deadlock retry";
    protected string $failure = "Baseline cố ý chưa bảo vệ đầy đủ: hai transaction lock ngược thứ tự";
    protected string $safeMechanism = 'Chưa xuất hiện ở baseline.';

    public function controls(): array { return [['name'=>'load','label'=>'Tải mô phỏng','type'=>'number','value'=>'10','min'=>1,'max'=>1000]]; }
    public function run(array $input): array
    {
        $load=$this->int($input,'load',10,1,1000);
        return LabEvidence::result('risk',['phase'=>'baseline','load'=>$load],[LabEvidence::row('failure','warning',$this->failure),LabEvidence::row('invariant','risk',$this->invariant)]);
    }
}
