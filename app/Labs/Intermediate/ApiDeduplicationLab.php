<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ApiDeduplicationLab extends AbstractIntermediateLab
{
    protected string $key = 'api-deduplication';
    protected string $title = 'API request deduplication';
    protected string $category = 'Reliability';
    protected string $summary = 'Double-click hoặc retry client tạo side effect trùng.';
    protected string $problem = 'Double-click hoặc retry client tạo side effect trùng.';
    protected string $invariant = 'Cùng idempotency key + payload nhận cùng canonical response; payload khác phải conflict.';

    public function controls(): array
    {
        return [
            ['name' => 'requests', 'label' => 'Requests', 'type' => 'number', 'value' => '6'],
            ['name' => 'same_payload', 'label' => 'Same Payload', 'type' => 'select', 'options' => ['yes' => 'Cùng payload', 'no' => 'Payload thay đổi']]
        ];
    }

    public function run(array $input): array
    {
        $requests=$this->int($input,'requests',6,1,100);$same=$this->str($input,'same_payload','yes')==='yes';$ev=[];if(!$same){$ev[]=LabEvidence::row('fingerprint','conflict','Cùng idempotency key nhưng payload khác → 409, không replay response cũ.');return LabEvidence::result('conflict',['executed'=>1,'conflicts'=>$requests-1],$ev);} $ev[]=LabEvidence::row('fingerprint','success','Fingerprint trùng; request đầu execute, phần còn lại replay canonical response.');return LabEvidence::result('deduplicated',['executed'=>1,'replayed'=>$requests-1],$ev);
    }
}
