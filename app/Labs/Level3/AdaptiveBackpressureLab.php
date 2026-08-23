<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class AdaptiveBackpressureLab extends AbstractRoadmapLab
{
    protected string $key = 'adaptive-backpressure';
    protected string $title = "Adaptive backpressure";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "downstream chậm";
    protected string $problem = "downstream chậm";
    protected string $invariant = "Invariant: admission control, concurrency limit";
    protected string $failure = "Baseline không xử lý đầy đủ: downstream chậm";
    protected string $safeMechanism = "Áp dụng admission control, concurrency limit để bảo vệ invariant và làm failure có evidence quan sát được.";
}
