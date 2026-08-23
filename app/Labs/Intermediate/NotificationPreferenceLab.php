<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class NotificationPreferenceLab extends AbstractIntermediateLab
{
    protected string $key = 'notification-preference';
    protected string $title = 'Notification preference inheritance';
    protected string $category = 'Configuration';
    protected string $summary = 'Org/team/user override nhau làm routing khó đoán.';
    protected string $problem = 'Org/team/user override nhau làm routing khó đoán.';
    protected string $invariant = 'Precedence phải deterministic và explicit disable không bị override ngược.';

    public function controls(): array
    {
        return [
            ['name' => 'org', 'label' => 'Org', 'type' => 'select', 'options' => ['on' => 'On', 'off' => 'Off', 'inherit' => 'Inherit']],
            ['name' => 'team', 'label' => 'Team', 'type' => 'select', 'options' => ['on' => 'On', 'off' => 'Off', 'inherit' => 'Inherit']],
            ['name' => 'user', 'label' => 'User', 'type' => 'select', 'options' => ['on' => 'On', 'off' => 'Off', 'inherit' => 'Inherit']]
        ];
    }

    public function run(array $input): array
    {
        $levels=['org'=>$this->str($input,'org','inherit'),'team'=>$this->str($input,'team','inherit'),'user'=>$this->str($input,'user','inherit')];$decision='off';$source='default';$ev=[];foreach($levels as $level=>$value){$ev[]=LabEvidence::row($level,'info','Evaluate preference layer.',['value'=>$value]);if($value==='off'){$decision='off';$source=$level;}elseif($value==='on'&&$decision!=='off'){$decision='on';$source=$level;}elseif($value==='on'&&$source==='default'){$decision='on';$source=$level;}}$ev[]=LabEvidence::row('decision',$decision==='on'?'success':'blocked','Explicit off có hiệu lực khóa override theo policy.',['decision'=>$decision,'source'=>$source]);return LabEvidence::result($decision,['decision'=>$decision,'source'=>$source],$ev);
    }
}
