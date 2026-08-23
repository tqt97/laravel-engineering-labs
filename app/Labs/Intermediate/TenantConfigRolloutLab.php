<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class TenantConfigRolloutLab extends AbstractIntermediateLab
{
    protected string $key = 'tenant-config-rollout';
    protected string $title = 'Config rollout theo tenant';
    protected string $category = 'Configuration';
    protected string $summary = 'Thay config cho tất cả tenant cùng lúc tăng blast radius.';
    protected string $problem = 'Thay config cho tất cả tenant cùng lúc tăng blast radius.';
    protected string $invariant = 'Một tenant luôn nhận cùng version trong rollout và có rollback path.';

    public function controls(): array
    {
        return [
            ['name' => 'tenant_id', 'label' => 'Tenant Id', 'type' => 'text', 'value' => 'tenant-42'],
            ['name' => 'rollout_percent', 'label' => 'Rollout Percent', 'type' => 'number', 'value' => '25'],
            ['name' => 'version', 'label' => 'Version', 'type' => 'text', 'value' => 'v2']
        ];
    }

    public function run(array $input): array
    {
        $tenant=$this->str($input,'tenant_id','tenant-42');$pct=$this->int($input,'rollout_percent',25,0,100);$version=$this->str($input,'version','v2');$bucket=hexdec(substr(hash('sha256',$tenant),0,8))%100;$enabled=$bucket<$pct;$ev=[LabEvidence::row('bucket','success','Hash tenant id tạo bucket deterministic.',['tenant'=>$tenant,'bucket'=>$bucket,'rollout'=>$pct]),LabEvidence::row('select','info','Tenant luôn nhận cùng config version cho cùng rollout window.',['selected'=>$enabled?$version:'stable'])];return LabEvidence::result($enabled?'candidate':'stable',['bucket'=>$bucket,'rollout'=>$pct.'%','config'=>$enabled?$version:'stable'],$ev);
    }
}
