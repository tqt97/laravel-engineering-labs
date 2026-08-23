<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class StaleWhileRevalidateLab extends AbstractRoadmapLab
{
    protected string $key = 'stale-while-revalidate';
    protected string $title = "Stale-while-revalidate";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "tránh stampede";
    protected string $problem = "tránh stampede";
    protected string $invariant = "Invariant: stale serving, async refresh";
    protected string $failure = "Baseline không xử lý đầy đủ: tránh stampede";
    protected string $safeMechanism = "Áp dụng stale serving, async refresh để bảo vệ invariant và làm failure có evidence quan sát được.";
}
