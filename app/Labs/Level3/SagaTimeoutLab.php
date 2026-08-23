<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class SagaTimeoutLab extends AbstractRoadmapLab
{
    protected string $key = 'saga-timeout';
    protected string $title = "Saga timeout";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "step không bao giờ trả lời";
    protected string $problem = "step không bao giờ trả lời";
    protected string $invariant = "Invariant: timeout, compensation";
    protected string $failure = "Baseline không xử lý đầy đủ: step không bao giờ trả lời";
    protected string $safeMechanism = "Áp dụng timeout, compensation để bảo vệ invariant và làm failure có evidence quan sát được.";
}
