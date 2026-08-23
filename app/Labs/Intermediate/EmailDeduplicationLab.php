<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class EmailDeduplicationLab extends AbstractIntermediateLab
{
    protected string $key = 'email-deduplication';
    protected string $title = 'Gửi email tránh duplicate';
    protected string $category = 'Reliability';
    protected string $summary = 'Queue retry sau timeout có thể gửi cùng email nhiều lần.';
    protected string $problem = 'Queue retry sau timeout có thể gửi cùng email nhiều lần.';
    protected string $invariant = 'Một delivery key chỉ tạo một side effect gửi mail logic.';

    public function controls(): array
    {
        return [
            ['name' => 'requests', 'label' => 'Requests', 'type' => 'number', 'value' => '8'],
            ['name' => 'delivery_key', 'label' => 'Delivery Key', 'type' => 'text', 'value' => 'invoice:1001:issued']
        ];
    }

    public function run(array $input): array
    {
        $requests=$this->int($input,'requests',8,1,100);$key=$this->str($input,'delivery_key','invoice:1001:issued');$ev=[];$ev[]=LabEvidence::row('delivery-key','success','Tạo stable delivery identity.',['key'=>$key]);$ev[]=LabEvidence::row('duplicates','replayed','Các retry sau đọc canonical delivery result thay vì gửi lại.',['requests'=>$requests,'side_effects'=>1]);return LabEvidence::result('deduplicated',['requests'=>$requests,'side effects'=>1,'replayed'=>$requests-1],$ev);
    }
}
