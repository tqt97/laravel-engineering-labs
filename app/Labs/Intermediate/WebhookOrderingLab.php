<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class WebhookOrderingLab extends AbstractIntermediateLab
{
    protected string $key = 'webhook-ordering';
    protected string $title = 'Webhook replay & out-of-order';
    protected string $category = 'Integration';
    protected string $summary = 'Event cũ hoặc duplicate có thể ghi đè state mới.';
    protected string $problem = 'Event cũ hoặc duplicate có thể ghi đè state mới.';
    protected string $invariant = 'Mỗi event id xử lý một lần và version thấp hơn không được rollback aggregate state.';

    public function controls(): array
    {
        return [
            ['name' => 'current_version', 'label' => 'Current Version', 'type' => 'number', 'value' => '5'],
            ['name' => 'incoming_version', 'label' => 'Incoming Version', 'type' => 'number', 'value' => '4'],
            ['name' => 'duplicate', 'label' => 'Duplicate', 'type' => 'select', 'options' => ['no' => 'Event mới', 'yes' => 'Duplicate event']]
        ];
    }

    public function run(array $input): array
    {
        $current=$this->int($input,'current_version',5,0,999);$incoming=$this->int($input,'incoming_version',4,0,999);$duplicate=$this->str($input,'duplicate','no')==='yes';$ev=[];
        if($duplicate){$ev[]=LabEvidence::row('inbox','replayed','event_id đã tồn tại nên ack nhưng không apply lại.');$out='duplicate';$applied=$current;}elseif($incoming<=$current){$ev[]=LabEvidence::row('ordering','ignored','Event version cũ không được rollback aggregate.',['current'=>$current,'incoming'=>$incoming]);$out='ignored';$applied=$current;}else{$applied=$incoming;$ev[]=LabEvidence::row('apply','applied','Apply event version mới và persist version watermark.',['new_version'=>$applied]);$out='applied';}return LabEvidence::result($out,['before'=>$current,'incoming'=>$incoming,'after'=>$applied],$ev);
    }
}
