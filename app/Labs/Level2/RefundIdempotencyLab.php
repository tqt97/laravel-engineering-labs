<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;
use App\Labs\Support\LabEvidence;

final class RefundIdempotencyLab extends AbstractRoadmapLab
{
    protected string $key = 'refund-idempotency';
    protected string $title = "Refund idempotency";
    protected string $category = 'Level 2 · Baseline';
    protected string $level = 'Level 2';
    protected string $summary = "retry không refund 2 lần";
    protected string $problem = "retry không refund 2 lần";
    protected string $invariant = "Invariant mục tiêu: idempotency key, reconciliation";
    protected string $failure = "Baseline cố ý chưa bảo vệ đầy đủ: retry không refund 2 lần";
    protected string $safeMechanism = 'Chưa xuất hiện ở baseline.';

    public function controls(): array { return [['name'=>'load','label'=>'Tải mô phỏng','type'=>'number','value'=>'10','min'=>1,'max'=>1000]]; }
    public function run(array $input): array
    {
        $load=$this->int($input,'load',10,1,1000);
        return LabEvidence::result('risk',['phase'=>'baseline','load'=>$load],[LabEvidence::row('failure','warning',$this->failure),LabEvidence::row('invariant','risk',$this->invariant)]);
    }
}
