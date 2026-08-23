<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;
use App\Labs\Support\LabEvidence;

final class OptimisticVsPessimisticLab extends AbstractRoadmapLab
{
    protected string $key = 'optimistic-vs-pessimistic';
    protected string $title = "Optimistic vs pessimistic";
    protected string $category = 'Level 3 · Baseline';
    protected string $level = 'Level 3';
    protected string $summary = "contention thay đổi theo workload";
    protected string $problem = "contention thay đổi theo workload";
    protected string $invariant = "Invariant mục tiêu: versioning, lock trade-off";
    protected string $failure = "Baseline cố ý chưa bảo vệ đầy đủ: contention thay đổi theo workload";
    protected string $safeMechanism = 'Chưa xuất hiện ở baseline.';

    public function controls(): array { return [['name'=>'load','label'=>'Tải mô phỏng','type'=>'number','value'=>'10','min'=>1,'max'=>1000]]; }
    public function run(array $input): array
    {
        $load=$this->int($input,'load',10,1,1000);
        return LabEvidence::result('risk',['phase'=>'baseline','load'=>$load],[LabEvidence::row('failure','warning',$this->failure),LabEvidence::row('invariant','risk',$this->invariant)]);
    }
}
