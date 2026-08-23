<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;
use App\Labs\Support\LabEvidence;

final class CqrsReadModelLab extends AbstractRoadmapLab
{
    protected string $key = 'cqrs-read-model';
    protected string $title = "CQRS read model";
    protected string $category = 'Level 4 · Baseline';
    protected string $level = 'Level 4';
    protected string $summary = "read shape khác write model đáng kể";
    protected string $problem = "read shape khác write model đáng kể";
    protected string $invariant = "Invariant mục tiêu: projection, eventual consistency";
    protected string $failure = "Baseline cố ý chưa bảo vệ đầy đủ: read shape khác write model đáng kể";
    protected string $safeMechanism = 'Chưa xuất hiện ở baseline.';

    public function controls(): array { return [['name'=>'load','label'=>'Tải mô phỏng','type'=>'number','value'=>'10','min'=>1,'max'=>1000]]; }
    public function run(array $input): array
    {
        $load=$this->int($input,'load',10,1,1000);
        return LabEvidence::result('risk',['phase'=>'baseline','load'=>$load],[LabEvidence::row('failure','warning',$this->failure),LabEvidence::row('invariant','risk',$this->invariant)]);
    }
}
