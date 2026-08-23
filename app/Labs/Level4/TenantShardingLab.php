<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class TenantShardingLab extends AbstractRoadmapLab
{
    protected string $key = 'tenant-sharding';
    protected string $title = "Tenant sharding";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "scale tenant độc lập";
    protected string $problem = "scale tenant độc lập";
    protected string $invariant = "Invariant: routing, migration, operational cost";
    protected string $failure = "Baseline không xử lý đầy đủ: scale tenant độc lập";
    protected string $safeMechanism = "Áp dụng routing, migration, operational cost để bảo vệ invariant và làm failure có evidence quan sát được.";
}
