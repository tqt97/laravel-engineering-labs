<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class TracePropagationLab extends AbstractRoadmapLab
{
    protected string $key = 'trace-propagation';
    protected string $title = "Trace propagation";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "request → queue → external API";
    protected string $problem = "request → queue → external API";
    protected string $invariant = "Invariant: correlation/trace context";
    protected string $failure = "Baseline không xử lý đầy đủ: request → queue → external API";
    protected string $safeMechanism = "Áp dụng correlation/trace context để bảo vệ invariant và làm failure có evidence quan sát được.";
}
