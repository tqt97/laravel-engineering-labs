<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class DataPartitioningLab extends AbstractRoadmapLab
{
    protected string $key = 'data-partitioning';
    protected string $title = "Data partitioning";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "table quá lớn";
    protected string $problem = "table quá lớn";
    protected string $invariant = "Invariant: partition key, hot partition";
    protected string $failure = "Baseline không xử lý đầy đủ: table quá lớn";
    protected string $safeMechanism = "Áp dụng partition key, hot partition để bảo vệ invariant và làm failure có evidence quan sát được.";
}
