<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class WarehouseAllocationLab extends AbstractRoadmapLab
{
    protected string $key = 'warehouse-allocation';
    protected string $title = "Warehouse allocation";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "chọn kho phù hợp";
    protected string $problem = "chọn kho phù hợp";
    protected string $invariant = "Invariant: Strategy, Specification";
    protected string $failure = "Baseline không xử lý đầy đủ: chọn kho phù hợp";
    protected string $safeMechanism = "Áp dụng Strategy, Specification để bảo vệ invariant và làm failure có evidence quan sát được.";
}
