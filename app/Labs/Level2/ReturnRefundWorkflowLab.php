<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class ReturnRefundWorkflowLab extends AbstractRoadmapLab
{
    protected string $key = 'return-refund-workflow';
    protected string $title = "Return/refund workflow";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "partial return/refund";
    protected string $problem = "partial return/refund";
    protected string $invariant = "Invariant: State machine, money, idempotency";
    protected string $failure = "Baseline không xử lý đầy đủ: partial return/refund";
    protected string $safeMechanism = "Áp dụng State machine, money, idempotency để bảo vệ invariant và làm failure có evidence quan sát được.";
}
