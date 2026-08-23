<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class DeadlockReproductionLab extends AbstractRoadmapLab
{
    protected string $key = 'deadlock-reproduction';
    protected string $title = "Deadlock reproduction";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "hai transaction lock ngược thứ tự";
    protected string $problem = "hai transaction lock ngược thứ tự";
    protected string $invariant = "Invariant: lock ordering, deadlock retry";
    protected string $failure = "Baseline không xử lý đầy đủ: hai transaction lock ngược thứ tự";
    protected string $safeMechanism = "Áp dụng lock ordering, deadlock retry để bảo vệ invariant và làm failure có evidence quan sát được.";
}
