<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class TaxCalculationLab extends AbstractRoadmapLab
{
    protected string $key = 'tax-calculation';
    protected string $title = "Tax calculation";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "rule theo vùng/loại hàng";
    protected string $problem = "rule theo vùng/loại hàng";
    protected string $invariant = "Invariant: Strategy, Specification";
    protected string $failure = "Baseline không xử lý đầy đủ: rule theo vùng/loại hàng";
    protected string $safeMechanism = "Áp dụng Strategy, Specification để bảo vệ invariant và làm failure có evidence quan sát được.";
}
