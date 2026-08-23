<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class DistributedRateLimitLab extends AbstractRoadmapLab
{
    protected string $key = 'distributed-rate-limit';
    protected string $title = "Distributed rate limit";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "nhiều app node";
    protected string $problem = "nhiều app node";
    protected string $invariant = "Invariant: Redis atomic algorithm";
    protected string $failure = "Baseline không xử lý đầy đủ: nhiều app node";
    protected string $safeMechanism = "Áp dụng Redis atomic algorithm để bảo vệ invariant và làm failure có evidence quan sát được.";
}
