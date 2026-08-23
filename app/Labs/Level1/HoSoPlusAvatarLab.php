<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;
use App\Labs\Support\LabEvidence;

final class HoSoPlusAvatarLab extends AbstractRoadmapLab
{
    protected string $key = 'ho-so-plus-avatar';
    protected string $title = "Hồ sơ + avatar";
    protected string $category = 'Level 1 · Baseline';
    protected string $level = 'Level 1';
    protected string $summary = "cập nhật profile/file đồng bộ";
    protected string $problem = "cập nhật profile/file đồng bộ";
    protected string $invariant = "Invariant mục tiêu: Form Request, storage, transaction boundary";
    protected string $failure = "Baseline cố ý chưa bảo vệ đầy đủ: cập nhật profile/file đồng bộ";
    protected string $safeMechanism = 'Chưa xuất hiện ở baseline.';

    public function controls(): array { return [['name'=>'load','label'=>'Tải mô phỏng','type'=>'number','value'=>'10','min'=>1,'max'=>1000]]; }
    public function run(array $input): array
    {
        $load=$this->int($input,'load',10,1,1000);
        return LabEvidence::result('risk',['phase'=>'baseline','load'=>$load],[LabEvidence::row('failure','warning',$this->failure),LabEvidence::row('invariant','risk',$this->invariant)]);
    }
}
