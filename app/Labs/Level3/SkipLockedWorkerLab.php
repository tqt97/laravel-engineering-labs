<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class SkipLockedWorkerLab extends AbstractRoadmapLab
{
    protected string $key = 'skip-locked-worker';
    protected string $title = "SKIP LOCKED worker";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "nhiều worker lấy cùng task";
    protected string $problem = "nhiều worker lấy cùng task";
    protected string $invariant = "Invariant: queue table, work stealing";
    protected string $failure = "Baseline không xử lý đầy đủ: nhiều worker lấy cùng task";
    protected string $safeMechanism = "Áp dụng queue table, work stealing để bảo vệ invariant và làm failure có evidence quan sát được.";
}
