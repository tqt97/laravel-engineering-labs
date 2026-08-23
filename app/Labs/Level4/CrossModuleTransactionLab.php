<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class CrossModuleTransactionLab extends AbstractRoadmapLab
{
    protected string $key = 'cross-module-transaction';
    protected string $title = "Cross-module transaction";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "modular monolith vẫn cần atomicity";
    protected string $problem = "modular monolith vẫn cần atomicity";
    protected string $invariant = "Invariant: module API, transaction ownership";
    protected string $failure = "Baseline không xử lý đầy đủ: modular monolith vẫn cần atomicity";
    protected string $safeMechanism = "Áp dụng module API, transaction ownership để bảo vệ invariant và làm failure có evidence quan sát được.";
}
