<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class BulkheadIsolationLab extends AbstractRoadmapLab
{
    protected string $key = 'bulkhead-isolation';
    protected string $title = "Bulkhead isolation";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "API A chậm kéo sập API B";
    protected string $problem = "API A chậm kéo sập API B";
    protected string $invariant = "Invariant: concurrency pool isolation";
    protected string $failure = "Baseline không xử lý đầy đủ: API A chậm kéo sập API B";
    protected string $safeMechanism = "Áp dụng concurrency pool isolation để bảo vệ invariant và làm failure có evidence quan sát được.";
}
