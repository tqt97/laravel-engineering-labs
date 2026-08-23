<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class ZeroDowntimeIndexLab extends AbstractRoadmapLab
{
    protected string $key = 'zero-downtime-index';
    protected string $title = "Zero-downtime index";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "index lớn production";
    protected string $problem = "index lớn production";
    protected string $invariant = "Invariant: concurrent index/build strategy";
    protected string $failure = "Baseline không xử lý đầy đủ: index lớn production";
    protected string $safeMechanism = "Áp dụng concurrent index/build strategy để bảo vệ invariant và làm failure có evidence quan sát được.";
}
