<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class WorkflowProcessManagerLab extends AbstractRoadmapLab
{
    protected string $key = 'workflow-process-manager';
    protected string $title = "Workflow process manager";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "nhiều step lâu dài";
    protected string $problem = "nhiều step lâu dài";
    protected string $invariant = "Invariant: durable state machine";
    protected string $failure = "Baseline không xử lý đầy đủ: nhiều step lâu dài";
    protected string $safeMechanism = "Áp dụng durable state machine để bảo vệ invariant và làm failure có evidence quan sát được.";
}
