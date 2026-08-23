<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class DataMaskingLab extends AbstractRoadmapLab
{
    protected string $key = 'data-masking';
    protected string $title = "Data masking";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "log/export không lộ PII";
    protected string $problem = "log/export không lộ PII";
    protected string $invariant = "Invariant: Decorator, policy";
    protected string $failure = "Baseline không xử lý đầy đủ: log/export không lộ PII";
    protected string $safeMechanism = "Áp dụng Decorator, policy để bảo vệ invariant và làm failure có evidence quan sát được.";
}
