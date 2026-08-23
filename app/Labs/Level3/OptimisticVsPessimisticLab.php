<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class OptimisticVsPessimisticLab extends AbstractRoadmapLab
{
    protected string $key = 'optimistic-vs-pessimistic';
    protected string $title = "Optimistic vs pessimistic";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "contention thay đổi theo workload";
    protected string $problem = "contention thay đổi theo workload";
    protected string $invariant = "Invariant: versioning, lock trade-off";
    protected string $failure = "Baseline không xử lý đầy đủ: contention thay đổi theo workload";
    protected string $safeMechanism = "Áp dụng versioning, lock trade-off để bảo vệ invariant và làm failure có evidence quan sát được.";
}
