<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class LeasePlusFencingTokenLab extends AbstractRoadmapLab
{
    protected string $key = 'lease-plus-fencing-token';
    protected string $title = "Lease + fencing token";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "lock hết hạn nhưng worker cũ vẫn chạy";
    protected string $problem = "lock hết hạn nhưng worker cũ vẫn chạy";
    protected string $invariant = "Invariant: fencing token";
    protected string $failure = "Baseline không xử lý đầy đủ: lock hết hạn nhưng worker cũ vẫn chạy";
    protected string $safeMechanism = "Áp dụng fencing token để bảo vệ invariant và làm failure có evidence quan sát được.";
}
