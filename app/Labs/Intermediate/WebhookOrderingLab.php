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

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
