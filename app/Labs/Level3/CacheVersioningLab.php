<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class CacheVersioningLab extends AbstractRoadmapLab
{
    protected string $key = 'cache-versioning';
    protected string $title = "Cache versioning";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "deploy/schema đổi làm cache cũ lỗi";
    protected string $problem = "deploy/schema đổi làm cache cũ lỗi";
    protected string $invariant = "Invariant: namespace/version key";
    protected string $failure = "Baseline không xử lý đầy đủ: deploy/schema đổi làm cache cũ lỗi";
    protected string $safeMechanism = "Áp dụng namespace/version key để bảo vệ invariant và làm failure có evidence quan sát được.";
}
