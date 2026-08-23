<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class PermissionInheritanceLab extends AbstractIntermediateLab
{
    protected string $key = 'permission-inheritance';
    protected string $title = 'Role/permission inheritance';
    protected string $category = 'Security';
    protected string $summary = 'Permission user/team/project chồng nhau và khó giải thích quyết định.';
    protected string $problem = 'Permission user/team/project chồng nhau và khó giải thích quyết định.';
    protected string $invariant = 'Explicit deny ưu tiên; quyết định cuối phải truy ra nguồn rule.';

    public function controls(): array
    {
        return [
            ['name' => 'org', 'label' => 'Org', 'type' => 'select', 'options' => ['allow' => 'Allow', 'deny' => 'Deny', 'inherit' => 'Inherit']],
            ['name' => 'team', 'label' => 'Team', 'type' => 'select', 'options' => ['allow' => 'Allow', 'deny' => 'Deny', 'inherit' => 'Inherit']],
            ['name' => 'user', 'label' => 'User', 'type' => 'select', 'options' => ['allow' => 'Allow', 'deny' => 'Deny', 'inherit' => 'Inherit']]
        ];
    }

    public function run(array $input): array
    {
        $levels=['org'=>$this->str($input,'org','inherit'),'team'=>$this->str($input,'team','inherit'),'user'=>$this->str($input,'user','inherit')];$ev=[];$decision='deny';$source='default';foreach($levels as $level=>$value){$ev[]=LabEvidence::row($level,'info','Evaluate permission layer.',['value'=>$value]);if($value==='deny'){$decision='deny';$source=$level;break;}if($value==='allow'){$decision='allow';$source=$level;}}$ev[]=LabEvidence::row('decision',$decision==='allow'?'success':'rejected','Explicit deny ưu tiên; decision có provenance.',['source'=>$source]);return LabEvidence::result($decision,['decision'=>$decision,'source'=>$source],$ev);
    }
}
