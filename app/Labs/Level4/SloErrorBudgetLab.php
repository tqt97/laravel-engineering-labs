<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class SloErrorBudgetLab extends AbstractRoadmapLab
{
    protected string $key = 'slo-error-budget';
    protected string $title = "SLO/Error budget";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "quyết định reliability bằng evidence";
    protected string $problem = "quyết định reliability bằng evidence";
    protected string $invariant = "Invariant: SLI, SLO, shedding";
    protected string $failure = "Baseline không xử lý đầy đủ: quyết định reliability bằng evidence";
    protected string $safeMechanism = "Áp dụng SLI, SLO, shedding để bảo vệ invariant và làm failure có evidence quan sát được.";
}
