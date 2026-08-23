<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;
use App\Labs\Support\LabEvidence;

final class SoIaChiLab extends AbstractRoadmapLab
{
    protected string $key = 'so-ia-chi';
    protected string $title = "Sổ địa chỉ";
    protected string $category = 'Level 1 · Baseline';
    protected string $level = 'Level 1';
    protected string $summary = "default address chỉ có một";
    protected string $problem = "default address chỉ có một";
    protected string $invariant = "Invariant mục tiêu: aggregate rule, unique/default invariant";
    protected string $failure = "Baseline cố ý chưa bảo vệ đầy đủ: default address chỉ có một";
    protected string $safeMechanism = 'Chưa xuất hiện ở baseline.';

    public function controls(): array { return [['name'=>'load','label'=>'Tải mô phỏng','type'=>'number','value'=>'10','min'=>1,'max'=>1000]]; }
    public function run(array $input): array
    {
        $load=$this->int($input,'load',10,1,1000);
        return LabEvidence::result('risk',['phase'=>'baseline','load'=>$load],[LabEvidence::row('failure','warning',$this->failure),LabEvidence::row('invariant','risk',$this->invariant)]);
    }
}
