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

                $evidence = [LabEvidence::row('baseline', 'warning', 'Baseline cố tình đơn giản để thấy pressure trước khi thêm invariant-safe design.', ['input' => $input])];
                return LabEvidence::result('baseline', ['mode' => 'naive'], $evidence);

    }
}
