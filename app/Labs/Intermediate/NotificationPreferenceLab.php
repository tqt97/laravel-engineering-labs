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

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
