<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class CircuitHalfOpenLab extends AbstractRoadmapLab
{
    protected string $key = 'circuit-half-open';
    protected string $title = "Circuit half-open";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "provider hồi phục";
    protected string $problem = "provider hồi phục";
    protected string $invariant = "Invariant: probe policy, state machine";
    protected string $failure = "Baseline không xử lý đầy đủ: provider hồi phục";
    protected string $safeMechanism = "Áp dụng probe policy, state machine để bảo vệ invariant và làm failure có evidence quan sát được.";
}
