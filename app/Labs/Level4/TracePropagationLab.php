<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;
use App\Labs\Support\LabEvidence;

final class TracePropagationLab extends AbstractRoadmapLab
{
    protected string $key = 'trace-propagation';
    protected string $title = "Trace propagation";
    protected string $category = 'Level 4 · Baseline';
    protected string $level = 'Level 4';
    protected string $summary = "request → queue → external API";
    protected string $problem = "request → queue → external API";
    protected string $invariant = "Invariant mục tiêu: correlation/trace context";
    protected string $failure = "Baseline cố ý chưa bảo vệ đầy đủ: request → queue → external API";
    protected string $safeMechanism = 'Chưa xuất hiện ở baseline.';

    public function controls(): array { return [['name'=>'load','label'=>'Tải mô phỏng','type'=>'number','value'=>'10','min'=>1,'max'=>1000]]; }
    public function run(array $input): array
    {
        $load=$this->int($input,'load',10,1,1000);
        return LabEvidence::result('risk',['phase'=>'baseline','load'=>$load],[LabEvidence::row('failure','warning',$this->failure),LabEvidence::row('invariant','risk',$this->invariant)]);
    }
}
