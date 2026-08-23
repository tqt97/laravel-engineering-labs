<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class CompensationFailureLab extends AbstractRoadmapLab
{
    protected string $key = 'compensation-failure';
    protected string $title = "Compensation failure";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "rollback business cũng fail";
    protected string $problem = "rollback business cũng fail";
    protected string $invariant = "Invariant: retry/reconcile/manual intervention";
    protected string $failure = "Baseline không xử lý đầy đủ: rollback business cũng fail";
    protected string $safeMechanism = "Áp dụng retry/reconcile/manual intervention để bảo vệ invariant và làm failure có evidence quan sát được.";
}
