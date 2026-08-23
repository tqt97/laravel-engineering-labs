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

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
