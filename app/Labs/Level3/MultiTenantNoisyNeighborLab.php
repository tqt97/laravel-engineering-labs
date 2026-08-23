<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class MultiTenantNoisyNeighborLab extends AbstractRoadmapLab
{
    protected string $key = 'multi-tenant-noisy-neighbor';
    protected string $title = "Multi-tenant noisy neighbor";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "tenant lớn chiếm resource";
    protected string $problem = "tenant lớn chiếm resource";
    protected string $invariant = "Invariant: quota, queue/db isolation";
    protected string $failure = "Baseline không xử lý đầy đủ: tenant lớn chiếm resource";
    protected string $safeMechanism = "Áp dụng quota, queue/db isolation để bảo vệ invariant và làm failure có evidence quan sát được.";
}
