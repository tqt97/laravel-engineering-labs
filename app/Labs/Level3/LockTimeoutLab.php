<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class LockTimeoutLab extends AbstractRoadmapLab
{
    protected string $key = 'lock-timeout';
    protected string $title = "Lock timeout";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "transaction giữ lock quá lâu";
    protected string $problem = "transaction giữ lock quá lâu";
    protected string $invariant = "Invariant: timeout budget, rollback";
    protected string $failure = "Baseline không xử lý đầy đủ: transaction giữ lock quá lâu";
    protected string $safeMechanism = "Áp dụng timeout budget, rollback để bảo vệ invariant và làm failure có evidence quan sát được.";
}
