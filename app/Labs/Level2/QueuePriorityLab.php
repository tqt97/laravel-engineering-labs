<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class QueuePriorityLab extends AbstractRoadmapLab
{
    protected string $key = 'queue-priority';
    protected string $title = "Queue priority";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "urgent job không bị bulk job chặn";
    protected string $problem = "urgent job không bị bulk job chặn";
    protected string $invariant = "Invariant: queue partitioning, fairness";
    protected string $failure = "Baseline không xử lý đầy đủ: urgent job không bị bulk job chặn";
    protected string $safeMechanism = "Áp dụng queue partitioning, fairness để bảo vệ invariant và làm failure có evidence quan sát được.";
}
